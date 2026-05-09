<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $currentPage = $request->input('current_page') ?? 1;
        $perPage = 3;
        $skip = ($currentPage - 1) * $perPage;

        $users = User::skip($skip)->take($perPage)->get();

        return response()->json($users->toResourceCollection(), 200);
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        try {
            $user = new User();
            $user->fill($data);
            $user->password = Hash::make((987654));
            $user->save();

            return response()->json($user, 200);
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'Erro ao criar usuário: ' . $ex->getMessage()
                ], 400);
        }
    }

    public function show(string $id)
    {
        try {
            $user = User::findOrFail($id);

            return response()->json($user->toResource(), 200);

        } catch (ModelNotFoundException $ex) {
            return response()->json([
                'message' => 'Usuario não encontrado'
                ], 404);
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'Erro ao exibir usuário: ' . $ex->getMessage()
                ], 400);
        }
    }

    public function update(UpdateUserRequest $request, string $id)
    {
        // dd($request->all());
        $data = $request->validated();

        try {
            $user = User::findOrFail($id);
            $user->update($data);

            return response()->json($user->toResource(), 200);
        } catch (ModelNotFoundException $ex) {
            return response()->json([
                'message' => 'Usuario ' . $id . ' não encontrado'
                ], 404);
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'Erro ao atualizar usuário: ' . $ex->getMessage()
                ], 400);
        }
    }

    public function destroy(string $id)
    {
        try {
            $removedUser = User::destroy($id);

            return $removedUser ? response()->json(null, 204) : throw new ModelNotFoundException("Usuario com ID {$id} não encontrado");
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'Erro ao deletar usuário: ' . $ex->getMessage()
                ], 400);
        }
    }
}
