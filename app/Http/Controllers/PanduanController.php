<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;

class PanduanController extends Controller
{
    private const JUDUL = [
        'admin' => 'Panduan Admin',
        'guru' => 'Panduan Guru dan Pengawas',
        'siswa' => 'Panduan Siswa',
        'impor-soal' => 'Excel dan Impor Soal',
        'spp' => 'Panduan Petugas SPP',
    ];

    public function __invoke(Request $request, ?string $bagian = null): View
    {
        $user = $request->user();
        $akses = match (true) {
            $user->isAdmin() => ['admin', 'guru', 'siswa', 'impor-soal', 'spp'],
            $user->isDosen() => ['guru', 'impor-soal', 'siswa'],
            $user->isSpp() => ['spp', 'siswa'],
            default => ['siswa'],
        };

        $bagian ??= $akses[0];
        abort_unless(in_array($bagian, $akses, true), 404);

        $tautan = ['](../../../public/' => ']('.rtrim(asset(''), '/').'/'];
        foreach ($akses as $slug) {
            $tautan[']('.$slug.'.md'] = ']('.route('panduan', $slug);
        }
        $dokumen = File::get(resource_path("views/panduan/{$bagian}.md"));
        $isi = Str::markdown(strtr($dokumen, $tautan), [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'heading_permalink' => ['insert' => 'none', 'id_prefix' => '', 'fragment_prefix' => '', 'apply_id_to_heading' => true],
        ], [new HeadingPermalinkExtension]);

        return view('panduan.index', [
            'judul' => 'Panduan',
            'subjudul' => self::JUDUL[$bagian],
            'bagian' => $bagian,
            'panduan' => array_replace(array_fill_keys($akses, ''), array_intersect_key(self::JUDUL, array_flip($akses))),
            'isi' => str_replace('<img ', '<img loading="lazy" decoding="async" ', $isi),
        ]);
    }
}
