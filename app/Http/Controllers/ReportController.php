<?php

namespace App\Http\Controllers;

use App\Models\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    private function getSessions()
    {
        return Session::with([
            'groupModule.group.students',
            'groupModule.module',
            'attendances.student'
        ])
        ->whereHas('groupModule', function ($query) {
            $query->where('professor_id', auth()->id());
        })
        ->latest('start_time')
        ->get();
    }

    public function index()
    {
        $sessions = $this->getSessions();

        $totalSessions = $sessions->count();
        $totalPresent = 0;
        $totalAbsent = 0;

        foreach ($sessions as $session) {
            $totalStudents = $session->groupModule->group->students->count();

            $present = $session->attendances
                ->where('status', 'present')
                ->count();

            $absent = max(0, $totalStudents - $present);

            $session->total_students = $totalStudents;
            $session->total_present = $present;
            $session->total_absent = $absent;

            $totalPresent += $present;
            $totalAbsent += $absent;
        }

        $statistics = [
            'sessions' => $totalSessions,
            'present' => $totalPresent,
            'absent' => $totalAbsent,
        ];

        return view('professor.reports.index', compact(
            'sessions',
            'statistics'
        ));
    }

    public function export()
    {
        $sessions = $this->getSessions();

        return response()->streamDownload(function () use ($sessions) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Groupe',
                'Module',
                'Date de début',
                'Date de fin',
                'Étudiants',
                'Présents',
                'Absents'
            ], ';');

            foreach ($sessions as $session) {
                $totalStudents = $session->groupModule->group->students->count();

                $present = $session->attendances
                    ->where('status', 'present')
                    ->count();

                $absent = max(0, $totalStudents - $present);

                fputcsv($file, [
                    $session->groupModule->group->name ?? '-',
                    $session->groupModule->module->name ?? '-',
                    $session->start_time?->format('d/m/Y H:i') ?? '-',
                    $session->end_time?->format('d/m/Y H:i') ?? '-',
                    $totalStudents,
                    $present,
                    $absent
                ], ';');
            }

            fclose($file);
        }, 'rapport_presences.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportExcel()
    {
        $sessions = $this->getSessions();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Liste des présences');

        $sheet->fromArray([
            [
                'Groupe',
                'Module',
                'Date',
                'Nom étudiant',
                'Email',
                'Statut',
                'Heure de présence'
            ]
        ], null, 'A1');

        $row = 2;

        foreach ($sessions as $session) {
            $students = $session->groupModule->group->students;

            foreach ($students as $student) {
                $attendance = $session->attendances
                    ->firstWhere('student_id', $student->id);

                $sheet->fromArray([
                    $session->groupModule->group->name ?? '-',
                    $session->groupModule->module->name ?? '-',
                    $session->start_time?->format('d/m/Y H:i') ?? '-',
                    $student->name,
                    $student->email,
                    $attendance->status ?? 'absent',
                    $attendance?->marked_at?->format('d/m/Y H:i') ?? '-'
                ], null, 'A' . $row);

                $row++;
            }
        }

        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'liste_presences.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportPdf()
    {
        $sessions = $this->getSessions();

        return Pdf::loadView('professor.reports.pdf', compact('sessions'))
            ->setPaper('a4', 'landscape')
            ->download('liste_presences.pdf');
    }
}