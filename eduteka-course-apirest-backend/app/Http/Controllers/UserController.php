<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserCollection;
use App\Http\Resources\UserResource;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $currentPage = $request->input('current_page', 1);
        $regPerPage = 3;

        $skip = ($currentPage - 1) * $regPerPage;

        $users =  User::skip($skip)->take($regPerPage)->orderByDesc('id')->get();

        $usersCollection = new UserCollection($users);

        return response($usersCollection, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        try {
            $user = new User();
            $user->fill($data);
            $user->password = Hash::make(123);
            $user->save();

            return response()->json(new UserResource($user), 201);

        } catch (\Exception $ex) {
            return response()->json(['message' => 'Falha ao inserir usuário!'], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return response($user, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        try {
            $user->update($data);

            return response()->json(new UserResource($user), 200);

        } catch (\Exception $ex) {
            return response()->json(['message' => 'Falha ao atualizar usuário!'], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            $removed = $user->delete();
            if(!$removed){
                throw new Exception();
            }
            return response()->noContent(204);

        } catch (\Exception $ex) {
            return response()->json(['message' => 'Falha ao remover usuário!'], 400);
        }
    }
}
