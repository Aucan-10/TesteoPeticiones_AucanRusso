<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Tarea;
use Illuminate\Http\Request;
class TareaController extends Controller
{
// 1. Consultar todas las tareas (GET)
public function index()
{
$tareas = Tarea::all();
return response()->json([
'mensaje' => 'Lista de tareas recuperada',
'datos' => $tareas
], 200);
}
// 2. Crear una nueva tarea (POST)
public function store(Request $request)
{
$request->validate([
'titulo' => 'required|string|max:255'
]);
$tarea = new Tarea();
$tarea->titulo = $request->input('titulo');
$tarea->save();

return response()->json([
'mensaje' => '¡Tarea creada con éxito!',
'datos' => $tarea
], 201);
}
}