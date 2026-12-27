<?php

namespace App\Http\Controllers;

use App\Models\GroupModule;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SeanceController extends Controller
{
    // Afficher les séances du professeur
    public function index()
    {
        $seances = Seance::with([
            'affectation.group',
            'affectation.module'
        ])
        ->whereHas('affectation', function ($query) {
            $query->where('professor_id', auth()->id());
        })
        ->latest()
        ->get();

        return view('seances.index', compact('seances'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        $affectations = GroupModule::with(['group', 'module'])
            ->where('professor_id', auth()->id())
            ->get();

        return view('seances.create', compact('affectations'));
    }

    // Créer une séance
    public function store(Request $request)
    {
        $request->validate([
            'group_module_id' => 'required|exists:group_module,id',
        ]);

        $affectation = GroupModule::where('id', $request->group_module_id)
            ->where('professor_id', auth()->id())
            ->first();

        if (!$affectation) {
            return back()->withInput()->with(
                'error',
                'Cette affectation ne vous appartient pas.'
            );
        }

        Seance::create([
            'group_module_id' => $affectation->id,
            'qr_token' => (string) Str::uuid(),
            'start_time' => null,
            'end_time' => null,
        ]);

        return redirect()->route('seances.index')
            ->with('success', 'Séance créée avec succès.');
    }

    // Vérifier que la séance appartient au professeur connecté
    private function verifierSeance($id)
    {
        return Seance::where('id', $id)
            ->whereHas('affectation', function ($query) {
                $query->where('professor_id', auth()->id());
            })
            ->firstOrFail();
    }

    // Démarrer une séance
    public function start($id)
    {
        $seance = $this->verifierSeance($id);

        if ($seance->start_time !== null) {
            return back()->with(
                'error',
                'Cette séance a déjà commencé ou est terminée.'
            );
        }

        $seance->update([
            'start_time' => now(),
        ]);

        return back()->with('success', 'Séance démarrée avec succès.');
    }

    // Terminer une séance
    public function close($id)
    {
        $seance = $this->verifierSeance($id);

        if ($seance->start_time === null) {
            return back()->with('error', 'Cette séance n’a pas encore commencé.');
        }

        if ($seance->end_time !== null) {
            return back()->with('error', 'Cette séance est déjà terminée.');
        }

        $seance->update([
            'end_time' => now(),
        ]);

        return back()->with('success', 'Séance terminée avec succès.');
    }

    // Consulter les présences
    public function presences($id)
    {
        $seance = $this->verifierSeance($id);

        $presences = DB::table('attendances')
            ->join('users', 'attendances.student_id', '=', 'users.id')
            ->where('attendances.session_id', $seance->id)
            ->select(
                'users.name as etudiant',
                'users.email',
                'attendances.status',
                'attendances.marked_at'
            )
            ->get();

        return view('seances.presences', compact('seance', 'presences'));
    }
}
