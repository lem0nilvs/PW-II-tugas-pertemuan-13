<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    private $kategori_list = [
        [
            'id' => 1,
            'nama' => 'Programming',
            'deskripsi' => 'Buku pemrograman dan coding',
            'jumlah_buku' => 25
        ],
        [
            'id' => 2,
            'nama' => 'Database',
            'deskripsi' => 'Buku database dan SQL',
            'jumlah_buku' => 18
        ],
        [
            'id' => 3,
            'nama' => 'Jaringan',
            'deskripsi' => 'Buku jaringan komputer',
            'jumlah_buku' => 12
        ],
        [
            'id' => 4,
            'nama' => 'Desain',
            'deskripsi' => 'Buku UI UX dan desain grafis',
            'jumlah_buku' => 15
        ],
        [
            'id' => 5,
            'nama' => 'Artificial Intelligence',
            'deskripsi' => 'Buku AI dan machine learning',
            'jumlah_buku' => 10
        ]
    ];

    public function index()
    {
        $kategori_list = $this->kategori_list;

        return view('kategori.index', compact('kategori_list'));
    }


    public function show($id)
    {
        $kategori = collect($this->kategori_list)
            ->firstWhere('id', $id);

        $semua_buku = [

            1 => [
                [
                    'kode' => 'BK-PROG-001',
                    'judul' => 'Belajar Laravel',
                    'penulis' => 'Ahmad',
                    'tahun' => 2024,
                    'stok' => 10
                ],
                [
                    'kode' => 'BK-PROG-002',
                    'judul' => 'Dasar C++',
                    'penulis' => 'Budi',
                    'tahun' => 2023,
                    'stok' => 7
                ]
            ],

            2 => [
                [
                    'kode' => 'BK-DB-001',
                    'judul' => 'MySQL untuk Pemula',
                    'penulis' => 'Andi',
                    'tahun' => 2024,
                    'stok' => 5
                ],
                [
                    'kode' => 'BK-DB-002',
                    'judul' => 'Mastering SQL',
                    'penulis' => 'Rina',
                    'tahun' => 2023,
                    'stok' => 8
                ]
            ],

            3 => [
                [
                    'kode' => 'BK-JR-001',
                    'judul' => 'Jaringan Komputer',
                    'penulis' => 'Dewi',
                    'tahun' => 2021,
                    'stok' => 6
                ],
                [
                    'kode' => 'BK-JR-002',
                    'judul' => 'Cisco Networking',
                    'penulis' => 'Fajar',
                    'tahun' => 2022,
                    'stok' => 4
                ]
            ],

            4 => [
                [
                    'kode' => 'BK-DSN-001',
                    'judul' => 'UI UX Design',
                    'penulis' => 'Lina',
                    'tahun' => 2024,
                    'stok' => 9
                ],
                [
                    'kode' => 'BK-DSN-002',
                    'judul' => 'Adobe Photoshop',
                    'penulis' => 'Rudi',
                    'tahun' => 2020,
                    'stok' => 3
                ]
            ],

            5 => [
                [
                    'kode' => 'BK-AI-001',
                    'judul' => 'Machine Learning Dasar',
                    'penulis' => 'Yusuf',
                    'tahun' => 2024,
                    'stok' => 12
                ],
                [
                    'kode' => 'BK-AI-002',
                    'judul' => 'Artificial Intelligence Modern',
                    'penulis' => 'Nadia',
                    'tahun' => 2023,
                    'stok' => 5
                ]
            ]
        ];

        $buku_list = $semua_buku[$id] ?? [];

        return view('kategori.show',
            compact('kategori', 'buku_list'));
    }



    public function search($keyword)
    {
        $hasil = collect($this->kategori_list)
            ->filter(function ($item) use ($keyword) {

                return str_contains(
                    strtolower($item['nama']),
                    strtolower($keyword)
                );
            });

        return view('kategori.search',
            compact('hasil', 'keyword'));
    }
}