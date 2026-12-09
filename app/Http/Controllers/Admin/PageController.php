<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    protected array $defaultPages = [
        [
            'title' => 'Sambutan Ketua Program Studi',
            'slug' => 'sambutan-kaprodi',
            'content' => '<p>Assalamu’alaikum Warahmatullahi Wabarakatuh.</p><p>Selamat datang di Program Studi Pendidikan Islam Anak Usia Dini (PIAUD) Fakultas Tarbiyah IAI Persis Bandung. Kami berkomitmen mendidik calon pendidik anak usia dini yang berkarakter islami, berwawasan luas, dan kompeten dalam stimulasi perkembangan anak.</p>',
            'meta_description' => 'Sambutan resmi Ketua Program Studi S1 PIAUD IAI Persis Bandung.',
            'is_published' => true,
        ],
        [
            'title' => 'Visi, Misi & Visi Keilmuan Program Studi',
            'slug' => 'visi-misi',
            'content' => '<h3>1. Visi Program Studi</h3><blockquote>&ldquo;Menjadi Program Studi unggul dalam pengembangan pendidik PIAUD yang profesional, inovatif, dan berkarakter tafaquh fiddin pada tahun 2043.&rdquo;</blockquote><h3>2. Visi Keilmuan Program Studi</h3><blockquote>&ldquo;Mengembangkan keilmuan Pendidikan Islam Anak Usia Dini yang integratif, holistik, dan berbasis tafaqquh fid-dīn.&rdquo;</blockquote><h3>3. Misi Program Studi</h3><ol type="a"><li>Menyelenggarakan pendidikan PIAUD yang bermutu, ramah anak, inklusif, berbasis perkembangan, dan berlandaskan tafaqquh fid-dīn.</li><li>Mengembangkan penelitian PIAUD yang relevan dengan perkembangan anak, keluarga, sekolah, teknologi, budaya, dan kebutuhan masyarakat.</li><li>Menyelenggarakan pengabdian kepada masyarakat dalam bentuk edukasi, pendampingan, literasi pengasuhan, perlindungan anak, dan penguatan layanan PAUD.</li><li>Mengembangkan tata kelola program studi yang efektif, akuntabel, berbasis data, dan berorientasi pada peningkatan mutu berkelanjutan.</li></ol>',
            'meta_description' => 'Visi Program Studi 2043, Visi Keilmuan, dan Misi Program Studi S1 PIAUD IAI Persis Bandung.',
            'is_published' => true,
        ],
        [
            'title' => 'Struktur Kurikulum & Mata Kuliah',
            'slug' => 'kurikulum',
            'content' => '<p>Kurikulum S1 PIAUD memadukan kompetensi pedagogik modern dengan nilai-nilai kepersisan dan pendidikan akhlak anak usia dini. Total beban studi 144 SKS terdistribusi dalam 8 semester dengan penekanan pada praktik lapangan dan laboratorium APE.</p>',
            'meta_description' => 'Kurikulum dan sebaran mata kuliah Program Studi S1 PIAUD.',
            'is_published' => true,
        ],
        [
            'title' => 'Profil Lulusan Program Studi (PL-1 s/d PL-5)',
            'slug' => 'profil-lulusan',
            'content' => '<h3>4. Profil Lulusan</h3><table><thead><tr><th>Kode</th><th>Profil</th><th>Deskripsi</th></tr></thead><tbody><tr><td><strong>PL-1</strong></td><td>Pendidik PIAUD Profesional</td><td>Mampu merancang, melaksanakan, dan mengevaluasi pembelajaran anak usia dini yang islami, berbasis perkembangan, bermain, aman, inklusif, dan reflektif.</td></tr><tr><td><strong>PL-2</strong></td><td>Pengelola/Administrator PAUD</td><td>Mampu mendukung pengelolaan satuan PAUD, lingkungan belajar, administrasi, supervisi, komunikasi, dan penjaminan mutu.</td></tr><tr><td><strong>PL-3</strong></td><td>Fasilitator Pengasuhan dan Perlindungan Anak</td><td>Mampu mendampingi keluarga dan komunitas dalam pengasuhan, deteksi dini, kesehatan-nutrisi, hak dan perlindungan anak, serta bimbingan dasar.</td></tr><tr><td><strong>PL-4</strong></td><td>Asisten Peneliti dan Pengembang Pembelajaran PAUD</td><td>Mampu melakukan penelitian dasar, mengolah data, mengembangkan media/model pembelajaran, dan mengomunikasikan hasil secara ilmiah.</td></tr><tr><td><strong>PL-5</strong></td><td>Edupreneur Bidang PAUD</td><td>Mampu merancang layanan, media, produk, atau program edukatif yang inovatif, etis, relevan, dan berkelanjutan.</td></tr></tbody></table>',
            'meta_description' => 'Profil lulusan resmi Program Studi S1 PIAUD IAI Persis Bandung (PL-1 sampai PL-5).',
            'is_published' => true,
        ],
    ];

    public function index()
    {
        // Auto initialize default pages if table is empty
        if (Page::count() === 0) {
            foreach ($this->defaultPages as $pageData) {
                Page::create($pageData);
            }
        }

        $pages = Page::orderBy('id')->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'required|string',
            'meta_description' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['is_published'] = $request->has('is_published');
        $validated['slug'] = Str::slug($validated['slug']);

        $page->update($validated);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman ' . $page->title . ' berhasil diperbarui.');
    }
}
