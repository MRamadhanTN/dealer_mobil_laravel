<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembeli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function me() {
        return Auth::guard('pembeli')->user();
    }

    public function login(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:pembeli,email',
            'password' => 'required',
        ]);

        if($validator->fails()) {
            return $this->ErrorResponse(400, 'BAD REQUEST', $this->ErrorMapper($validator->errors()->toArray()));
        }

        try {
            $login = Auth::guard('pembeli')->attempt($request->only('email', 'password'));
            if (!$login) return $this->ErrorResponse(401, 'BAD REQUEST', 'email atau password salah');

            $data = $this->me();
            $data['token'] = $data->createToken($data->email)->plainTextToken;

            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(400, 'BAD REQUEST', $th->getMessage());
        }
    }

    public function logout() {
        try {
            Auth::user()->currentAccessToken()->delete();

            return $this->SuccessResponse(204, 'NO CONTENT');
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'BAD REQUEST', $th->getMessage());
        }
    }

    public function user() {
        try {
            $data = Auth::user();

            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'BAD REQUEST', $th->getMessage());
        }
    }

    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            'ktp' => 'required|unique:pembeli,ktp',
            'nama' => 'required|min:3',
            'email' => 'required|email|unique:pembeli,email',
            'password' => 'required',
        ]);

        if($validator->fails()) {
            return $this->ErrorResponse(400, 'BAD REQUEST', $this->ErrorMapper($validator->errors()->toArray()));
        }

        try {
            DB::beginTransaction();
            $request['password'] = bcrypt($request->password);
            $request['alamat'] = '-';
            $request['telp'] = '-';
            $user = Pembeli::create($request->all());

            $user['token'] = $user->createToken($request->email)->plainTextToken;

            DB::commit();
            return $this->SuccessResponse(200, 'OK', $user);
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->ErrorResponse(500, 'BAD REQUEST', $th->getMessage());
        }
    }
}