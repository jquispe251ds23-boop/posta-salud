<?php

namespace App\Http\Controllers;

use App\Models\PersonalMedico;
use App\Http\Requests\StorePersonalMedicoRequest;
use App\Http\Requests\UpdatePersonalMedicoRequest;
use Illuminate\Http\Request;
use App\Models\User;
class PersonalMedicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $especialidad = $request->input('especialidad');
        $estado = $request->input('estado', 'activos');

        $personal = PersonalMedico::query()
            ->deEspecialidad($especialidad)
            ->when($estado === 'activos', fn($q) => $q->activos())
            ->when($estado === 'inactivos', fn($q) => $q->where('activo', false))
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('apellidos', 'ilike', "%$buscar%")
                        ->orWhere('dni', 'like', "$buscar%")
                        ->orWhere('colegiatura', 'like', "$buscar%");
                });
            })
            ->withCount('citas')
            ->orderBy('apellidos')
            ->paginate(10)
            ->withQueryString();

        return view(
            'personal-medico.index',
            compact('personal', 'buscar', 'especialidad', 'estado')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cuentasDisponibles = User::where('rol', 'personal_medico')
            ->whereDoesntHave('personalMedico')
            ->orderBy('name')
            ->get();

        return view('personal-medico.create', compact('cuentasDisponibles'));
    }

    public function store(StorePersonalMedicoRequest $request)
    {
        $medico = PersonalMedico::create($request->validated());

        return redirect()->route('personal-medico.show', $medico)
            ->with('ok', 'Profesional registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PersonalMedico $personalMedico)
    {
        $personalMedico->load('user');
        $personalMedico->loadCount('citas');

        $proximasCitas = $personalMedico->citas()
            ->with('paciente')
            ->where('fecha_hora', '>=', now())
            ->orderBy('fecha_hora')
            ->limit(5)
            ->get();

        return view('personal-medico.show', [
            'medico' => $personalMedico,
            'proximasCitas' => $proximasCitas,
        ]);
    }

    public function edit(PersonalMedico $personalMedico)
    {
        $cuentasDisponibles = User::where('rol', 'personal_medico')
            ->where(function ($q) use ($personalMedico) {
                $q->whereDoesntHave('personalMedico')
                    ->orWhere('id', $personalMedico->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('personal-medico.edit', [
            'medico' => $personalMedico,
            'cuentasDisponibles' => $cuentasDisponibles,
        ]);
    }

    public function update(UpdatePersonalMedicoRequest $request, PersonalMedico $personalMedico)
    {
        $personalMedico->update($request->validated());

        return redirect()->route('personal-medico.show', $personalMedico)
            ->with('ok', 'Datos del profesional actualizados correctamente.');
    }
    public function cambiarEstado(PersonalMedico $personalMedico)
    {
        $personalMedico->update(['activo' => !$personalMedico->activo]);

        if ($personalMedico->activo) {
            return back()->with('ok', 'Profesional activado.');
        }

        $pendientes = $personalMedico->citas()
            ->where('fecha_hora', '>=', now())
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->count();

        $aviso = 'Profesional desactivado: ya no recibirá nuevas citas (RN04).';
        if ($pendientes > 0) {
            $aviso .= " Tiene $pendientes citas próximas por reprogramar.";
        }

        return back()->with('ok', $aviso);
    }

}
