<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function editCompany()
    {
        return view('profile.company');
    }

    public function updateCompany(Request $request)
    {
        $request->validate([
            'empresa'      => ['nullable','string','max:150'],
            'empresa_logo' => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'], // 2MB
        ]);

        $user = $request->user();

        if ($request->filled('empresa')) {
            $user->empresa = $request->string('empresa');
        }

        if ($request->hasFile('empresa_logo')) {
            $empresaSlug = Str::slug($user->empresa ?: ($user->nombre.'-'.$user->id));
            $ext = $request->file('empresa_logo')->getClientOriginalExtension();
            $filename = $empresaSlug.'-'.uniqid().'.'.$ext;

            if ($user->empresa_logo && Storage::disk('public')->exists($user->empresa_logo)) {
                Storage::disk('public')->delete($user->empresa_logo);
            }

            $path = $request->file('empresa_logo')->storeAs('empresas', $filename, 'public');
            $user->empresa_logo = $path;
        }

        $user->save();

        return back()->with('status','Datos de empresa actualizados.');
    }
}