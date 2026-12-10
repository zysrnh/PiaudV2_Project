<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Support\MediaStorage;

class HomepageController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::where('group', 'homepage')
            ->orWhere('group', 'general')
            ->pluck('value', 'key')
            ->toArray();

        return view('admin.homepage.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'home_about_photo_file' => 'nullable|file|max:4096',
        ]);

        if ($request->hasFile('home_about_photo_file')) {
            $file = $request->file('home_about_photo_file');
            $ext = strtolower($file->getClientOriginalExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                return back()->withErrors(['home_about_photo_file' => 'Format gambar harus JPG, PNG, WebP, atau GIF.']);
            }

            $oldPhoto = SiteSetting::where('key', 'home_about_photo')->value('value');
            if ($oldPhoto) {
                MediaStorage::delete($oldPhoto);
            }

            $newPhotoUrl = MediaStorage::store($file, 'homepage');
            SiteSetting::updateOrCreate(
                ['key' => 'home_about_photo'],
                ['value' => $newPhotoUrl, 'group' => 'homepage']
            );
        }

        $data = $request->except(['_token', '_method', 'home_about_photo_file']);

        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value ?? '',
                    'group' => 'homepage'
                ]
            );
        }

        return redirect()->route('admin.homepage.index')
            ->with('success', 'Konten halaman beranda berhasil diperbarui!');
    }
}
