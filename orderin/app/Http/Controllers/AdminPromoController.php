<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class AdminPromoController extends Controller
{
    public function index()
    {
        return view('admin.promo.index', [
            'promos' => Promo::orderBy('slot')->get()->keyBy('slot'),
        ]);
    }

    public function update(Request $request, int $slot)
    {
        abort_unless($slot >= 1 && $slot <= 3, 404);

        $promo = Promo::where('slot', $slot)->first();
        $rules = [
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'gambar_mobile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];

        if (!$promo) {
            $rules['gambar'] = 'required|image|mimes:jpg,jpeg,png,webp|max:4096';
        }

        $request->validate($rules, [
            'gambar.required' => 'Pilih foto desktop untuk slot promo baru.',
            'gambar.image' => 'File promo harus berupa gambar.',
            'gambar.mimes' => 'Foto promo harus JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran setiap foto maksimal 4 MB.',
            'gambar_mobile.image' => 'File promo mobile harus berupa gambar.',
            'gambar_mobile.mimes' => 'Foto promo mobile harus JPG, PNG, atau WebP.',
            'gambar_mobile.max' => 'Ukuran setiap foto maksimal 4 MB.',
        ]);

        if (!$request->hasFile('gambar') && !$request->hasFile('gambar_mobile')) {
            return back()->withErrors(['gambar' => 'Pilih foto yang ingin diperbarui.']);
        }

        $directory = public_path('uploads/promos');
        File::ensureDirectoryExists($directory);

        $promo = $promo ?: new Promo(['slot' => $slot]);
        if ($request->hasFile('gambar')) {
            $promo->gambar = $this->storeImage($request->file('gambar'), $directory, $slot, 'desktop');
        }
        if ($request->hasFile('gambar_mobile')) {
            $promo->gambar_mobile = $this->storeImage($request->file('gambar_mobile'), $directory, $slot, 'mobile');
        }
        $promo->save();

        return back()->with('ok', "Foto promo slide {$slot} berhasil diperbarui.");
    }

    private function storeImage(UploadedFile $file, string $directory, int $slot, string $variant): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = "promo_{$slot}_{$variant}_" . bin2hex(random_bytes(6)) . ".{$extension}";
        $file->move($directory, $filename);

        return $filename;
    }
}
