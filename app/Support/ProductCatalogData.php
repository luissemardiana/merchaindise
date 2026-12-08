<?php

namespace App\Support;

final class ProductCatalogData
{
    /**
     * Canonical size options exposed to customers (excludes chart axis labels).
     *
     * @return array<int, array{code: string, display_name: string, sort_order: int}>
     */
    public static function sizes(): array
    {
        return [
            ['code' => 'S', 'display_name' => 'S', 'sort_order' => 1],
            ['code' => 'M', 'display_name' => 'M', 'sort_order' => 2],
            ['code' => 'L', 'display_name' => 'L', 'sort_order' => 3],
            ['code' => 'XL', 'display_name' => 'XL', 'sort_order' => 4],
            ['code' => 'XXL', 'display_name' => 'XXL', 'sort_order' => 5],
            ['code' => 'XXXL', 'display_name' => 'XXXL', 'sort_order' => 6],
        ];
    }

    /**
     * Realistic product specifications, materials, variants, and size charts.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function products(): array
    {
        return [
            [
                'category_slug' => 'jaket',
                'name' => 'Jaket MBA',
                'slug' => 'varsity-triwear-26',
                'material' => 'Superdenim Cotton Twill 12 oz (Blue Navy) · Full Furing Katun Asahi',
                'description' => <<<'TEXT'
Jaket kerja resmi angkatan berkerah (pointed collar) dalam warna Blue Navy yang tegas dan rapi untuk kegiatan akademik maupun lapangan. Menggunakan kain luar Superdenim Cotton Twill 12 oz dengan tenunan rapat dan lapisan dalam full furing katun Asahi hitam yang sejuk serta nyaman dipakai seharian.

Spesifikasi & Detail Konstruksi:
- Resleting depan full metal zipper warna silver yang kuat dan tidak mudah macet.
- 1 saku bobok (welt pocket) di dada kanan dan 2 saku samping miring untuk penyimpanan harian.
- Bordir komputer presisi berwarna putih & emblem resmi: logo "HEBAT BERGERAK" di dada kiri, emblem HMP & UGM di kedua lengan atas, serta tulisan "MAHASISWA PASCASARJANA UNIVERSITAS GADJAH MADA" di punggung.
- Manset lengan berkancing tekan (snap button) dan waist tab adjuster di sisi pinggang kiri-kanan.
- Tersedia dalam 2 pilihan cutting: Regular Fit (potongan standar klasik) dan Boxy Fit (panjang sedikit lebih ringkas dengan lingkar dada & bahu lebih lega).

Perawatan: Cuci terbalik dengan air dingin, hindari pemutih, dan setrika suhu sedang dengan lapisan kain di atas area bordir.
TEXT,
                'price' => 250000,
                'stock' => 42,
                'is_featured' => true,
                'images' => [
                    ['url' => 'products/hmp-ugm-work-jacket.png', 'alt' => 'Jaket MBA tampak depan dan belakang', 'sort' => 1],
                ],
                'charts' => [
                    ['cutting' => 'Regular Fit', 'label' => 'S', 'length_cm' => 65.0, 'width_cm' => 52.0, 'shoulder_cm' => 45.0, 'sleeve_cm' => 60.0, 'notes' => 'TB 155–165 cm · BB 50–60 kg', 'sort_order' => 1],
                    ['cutting' => 'Regular Fit', 'label' => 'M', 'length_cm' => 67.0, 'width_cm' => 55.0, 'shoulder_cm' => 47.0, 'sleeve_cm' => 61.5, 'notes' => 'TB 163–172 cm · BB 58–68 kg', 'sort_order' => 2],
                    ['cutting' => 'Regular Fit', 'label' => 'L', 'length_cm' => 69.0, 'width_cm' => 58.0, 'shoulder_cm' => 49.0, 'sleeve_cm' => 63.0, 'notes' => 'TB 170–178 cm · BB 66–78 kg', 'sort_order' => 3],
                    ['cutting' => 'Regular Fit', 'label' => 'XL', 'length_cm' => 71.0, 'width_cm' => 61.0, 'shoulder_cm' => 51.0, 'sleeve_cm' => 64.5, 'notes' => 'TB 175–183 cm · BB 76–88 kg', 'sort_order' => 4],
                    ['cutting' => 'Regular Fit', 'label' => 'XXL', 'length_cm' => 73.0, 'width_cm' => 64.0, 'shoulder_cm' => 53.0, 'sleeve_cm' => 66.0, 'notes' => 'TB 178–188 cm · BB 86–98 kg', 'sort_order' => 5],
                    ['cutting' => 'Regular Fit', 'label' => 'XXXL', 'length_cm' => 75.0, 'width_cm' => 67.0, 'shoulder_cm' => 55.0, 'sleeve_cm' => 67.0, 'notes' => 'TB >180 cm · BB 95–110 kg', 'sort_order' => 6],
                    ['cutting' => 'Boxy Fit', 'label' => 'S', 'length_cm' => 60.0, 'width_cm' => 55.0, 'shoulder_cm' => 48.0, 'sleeve_cm' => 58.5, 'notes' => 'TB 155–165 cm · BB 50–62 kg', 'sort_order' => 7],
                    ['cutting' => 'Boxy Fit', 'label' => 'M', 'length_cm' => 62.0, 'width_cm' => 58.0, 'shoulder_cm' => 50.0, 'sleeve_cm' => 60.0, 'notes' => 'TB 163–172 cm · BB 60–72 kg', 'sort_order' => 8],
                    ['cutting' => 'Boxy Fit', 'label' => 'L', 'length_cm' => 64.0, 'width_cm' => 61.0, 'shoulder_cm' => 52.0, 'sleeve_cm' => 61.5, 'notes' => 'TB 170–178 cm · BB 70–82 kg', 'sort_order' => 9],
                    ['cutting' => 'Boxy Fit', 'label' => 'XL', 'length_cm' => 66.0, 'width_cm' => 64.0, 'shoulder_cm' => 54.0, 'sleeve_cm' => 63.0, 'notes' => 'TB 175–183 cm · BB 80–92 kg', 'sort_order' => 10],
                    ['cutting' => 'Boxy Fit', 'label' => 'XXL', 'length_cm' => 68.0, 'width_cm' => 67.0, 'shoulder_cm' => 56.0, 'sleeve_cm' => 64.5, 'notes' => 'TB 178–188 cm · BB 90–102 kg', 'sort_order' => 11],
                    ['cutting' => 'Boxy Fit', 'label' => 'XXXL', 'length_cm' => 70.0, 'width_cm' => 70.0, 'shoulder_cm' => 58.0, 'sleeve_cm' => 65.5, 'notes' => 'TB >180 cm · BB 98–115 kg', 'sort_order' => 12],
                ],
                'variants' => [
                    ['variant_type' => 'fit', 'variant_name' => 'Regular Fit', 'stock' => 20],
                    ['variant_type' => 'fit', 'variant_name' => 'Boxy Fit', 'stock' => 22],
                ],
                'motifs' => [],
            ],
            [
                'category_slug' => 'batik',
                'name' => 'Batik Angkatan',
                'slug' => 'batik-akademia',
                'material' => '100% Katun Primisima 40s (Handprint Cabut Warna) · Lapis Trikot Halus',
                'description' => <<<'TEXT'
Kemeja batik resmi angkatan dengan palet biru navy pekat dan krem sogan klasik yang dirancang untuk acara formal kampus, seminar, hingga sidang. Menggunakan 100% Katun Primisima 40s bertekstur halus dan ringan, diproses dengan teknik handprint cabut warna agar pewarnaan meresap kuat serta tidak mudah pudar.

Spesifikasi & Detail Konstruksi:
- Lapisan dalam full trikot halus agar kain jatuh rapi, tidak menerawang, dan tetap berstruktur sepanjang hari.
- Kerah kemeja tegak (regular collar) dengan plaket kancing depan tersembunyi (hidden button) untuk siluet bersih.
- Penyesuaian pola jahitan (motif nyambung/matching) pada bagian dada depan dan sambungan lengan.
- Tersedia dalam pilihan Motif Arsitektur dan Motif Garuda dengan manset lengan berkancing rapi.

Perawatan: Cuci lembut menggunakan lerak atau deterjen cair tanpa pemutih, jemur di tempat teduh, dan setrika dari sisi dalam pada suhu rendah–sedang.
TEXT,
                'price' => 365000,
                'stock' => 36,
                'is_featured' => true,
                'images' => [
                    ['url' => 'products/batik-couple.png', 'alt' => 'Batik Angkatan warna navy sogan', 'sort' => 1],
                ],
                'charts' => [
                    ['cutting' => 'Regular Formal', 'label' => 'S', 'length_cm' => 69.0, 'width_cm' => 50.0, 'shoulder_cm' => 43.0, 'sleeve_cm' => 59.0, 'notes' => 'TB 158–166 cm · BB 50–58 kg', 'sort_order' => 1],
                    ['cutting' => 'Regular Formal', 'label' => 'M', 'length_cm' => 71.0, 'width_cm' => 53.0, 'shoulder_cm' => 45.0, 'sleeve_cm' => 60.5, 'notes' => 'TB 165–173 cm · BB 58–68 kg', 'sort_order' => 2],
                    ['cutting' => 'Regular Formal', 'label' => 'L', 'length_cm' => 73.0, 'width_cm' => 56.0, 'shoulder_cm' => 47.0, 'sleeve_cm' => 62.0, 'notes' => 'TB 171–179 cm · BB 68–78 kg', 'sort_order' => 3],
                    ['cutting' => 'Regular Formal', 'label' => 'XL', 'length_cm' => 75.0, 'width_cm' => 59.0, 'shoulder_cm' => 49.0, 'sleeve_cm' => 63.5, 'notes' => 'TB 176–184 cm · BB 78–88 kg', 'sort_order' => 4],
                    ['cutting' => 'Regular Formal', 'label' => 'XXL', 'length_cm' => 77.0, 'width_cm' => 62.0, 'shoulder_cm' => 51.0, 'sleeve_cm' => 64.5, 'notes' => 'TB 178–186 cm · BB 88–98 kg', 'sort_order' => 5],
                    ['cutting' => 'Regular Formal', 'label' => 'XXXL', 'length_cm' => 79.0, 'width_cm' => 65.0, 'shoulder_cm' => 53.0, 'sleeve_cm' => 65.5, 'notes' => 'TB >180 cm · BB 96–110 kg', 'sort_order' => 6],
                ],
                'variants' => [],
                'motifs' => [
                    ['name' => 'Motif Arsitektur', 'stock' => 18],
                    ['name' => 'Motif Garuda', 'stock' => 18],
                ],
            ],
            [
                'category_slug' => 'kaos',
                'name' => 'Kaos MBA',
                'slug' => 'identity-heavy-tee',
                'material' => '100% Cotton Combed 20s Heavyweight (225 gsm · Enzyme Wash)',
                'description' => <<<'TEXT'
Kaos unisex harian berpotongan relaxed fit dengan bahu sedikit turun (dropped shoulder) yang jatuh rapi di badan tanpa terasa gerah. Dibuat dari 100% Cotton Combed 20s heavyweight 225 gsm dengan finishing enzyme wash sehingga kain terasa padat, halus, tidak menerawang, dan nyaman digunakan sebagai luaran maupun inner jaket.

Spesifikasi & Detail Konstruksi:
- Kerah bulat (crew neck) dengan rib katun tebal 2,5 cm yang kokoh dan tidak mudah bergelombang setelah dicuci berulang kali.
- Jahitan rantai (chain stitch) pada bagian bahu dalam dilengkapi neck tape penutup jahitan agar nyaman di leher.
- Jahitan overdeck dua jarum yang rapat pada ujung lengan dan kelim bawah.
- Tersedia pilihan warna Jet Black, Navy, dan White untuk penggunaan kasual maupun kegiatan angkatan.

Perawatan: Cuci dengan air suhu normal tanpa pemutih, hindari mesin pengering bersuhu tinggi agar penyusutan minimal, dan setrika pada suhu sedang.
TEXT,
                'price' => 185000,
                'stock' => 70,
                'is_featured' => true,
                'images' => [
                    ['url' => 'products/kaos-mba-studio.jpg', 'alt' => 'Kaos MBA potongan relaxed fit', 'sort' => 1],
                ],
                'charts' => [
                    ['cutting' => 'Relaxed Fit', 'label' => 'S', 'length_cm' => 67.0, 'width_cm' => 51.0, 'shoulder_cm' => 47.0, 'sleeve_cm' => 22.0, 'notes' => 'TB 155–165 cm · BB 48–58 kg', 'sort_order' => 1],
                    ['cutting' => 'Relaxed Fit', 'label' => 'M', 'length_cm' => 70.0, 'width_cm' => 54.0, 'shoulder_cm' => 49.0, 'sleeve_cm' => 23.5, 'notes' => 'TB 163–173 cm · BB 58–68 kg', 'sort_order' => 2],
                    ['cutting' => 'Relaxed Fit', 'label' => 'L', 'length_cm' => 73.0, 'width_cm' => 57.0, 'shoulder_cm' => 51.0, 'sleeve_cm' => 25.0, 'notes' => 'TB 170–178 cm · BB 68–78 kg', 'sort_order' => 3],
                    ['cutting' => 'Relaxed Fit', 'label' => 'XL', 'length_cm' => 75.0, 'width_cm' => 60.0, 'shoulder_cm' => 53.0, 'sleeve_cm' => 26.5, 'notes' => 'TB 175–183 cm · BB 78–88 kg', 'sort_order' => 4],
                    ['cutting' => 'Relaxed Fit', 'label' => 'XXL', 'length_cm' => 77.0, 'width_cm' => 63.0, 'shoulder_cm' => 55.0, 'sleeve_cm' => 27.5, 'notes' => 'TB 178–186 cm · BB 88–98 kg', 'sort_order' => 5],
                    ['cutting' => 'Relaxed Fit', 'label' => 'XXXL', 'length_cm' => 79.0, 'width_cm' => 66.0, 'shoulder_cm' => 57.0, 'sleeve_cm' => 28.5, 'notes' => 'TB >180 cm · BB 96–112 kg', 'sort_order' => 6],
                ],
                'variants' => [
                    ['variant_type' => 'color', 'variant_name' => 'Jet Black', 'stock' => 25],
                    ['variant_type' => 'color', 'variant_name' => 'Navy', 'stock' => 25],
                    ['variant_type' => 'color', 'variant_name' => 'White', 'stock' => 20],
                ],
                'motifs' => [],
            ],
            [
                'category_slug' => 'korsa',
                'name' => 'Baju Korsa',
                'slug' => 'baju-korsa',
                'material' => 'American Drill Grade A (Blue Navy) · Jahitan Double-Needle',
                'description' => <<<'TEXT'
Kemeja korsa (PDH) resmi angkatan dan organisasi dalam warna Blue Navy yang rapi, tegas, dan nyaman dipakai untuk rapat, kegiatan akademik, maupun tugas lapangan. Menggunakan kain American Drill Grade A dengan tenunan rapat yang tidak mudah kusut, tetap sejuk saat dikenakan seharian, serta kuat untuk bordir komputer logo organisasi.

Spesifikasi & Detail Konstruksi:
- Kerah kemeja tegak (pointed collar) dengan bukaan kancing penuh di bagian depan dan jahitan rantai yang rapi.
- 2 saku dada bertutup kancing (flap pocket) yang fungsional, dilengkapi slot pena khusus pada saku kiri.
- Skoder bahu (epaulette) berkancing di kiri dan kanan untuk tampilan PDH kampus yang berstruktur.
- Tersedia dalam 2 pilihan lengan: Lengan Panjang (dilengkapi manset berkancing dan skoder lipat lengan) serta Lengan Pendek.
- Konstruksi jahitan double-needle topstitch pada bahu dan sisi badan agar tahan lama untuk pemakaian rutin.

Perawatan: Cuci dengan air suhu normal menggunakan deterjen lembut, hindari pemutih, jemur terbalik di tempat teduh, dan setrika suhu sedang.
TEXT,
                'price' => 215000,
                'stock' => 48,
                'is_featured' => true,
                'images' => [
                    ['url' => 'products/baju-korsa-studio.jpg', 'alt' => 'Baju Korsa PDH warna Blue Navy tampak depan', 'sort' => 1],
                ],
                'charts' => [
                    ['cutting' => 'Lengan Panjang', 'label' => 'S', 'length_cm' => 68.0, 'width_cm' => 50.0, 'shoulder_cm' => 43.0, 'sleeve_cm' => 59.0, 'notes' => 'TB 155–165 cm · BB 48–58 kg', 'sort_order' => 1],
                    ['cutting' => 'Lengan Panjang', 'label' => 'M', 'length_cm' => 70.0, 'width_cm' => 53.0, 'shoulder_cm' => 45.0, 'sleeve_cm' => 60.5, 'notes' => 'TB 163–172 cm · BB 58–68 kg', 'sort_order' => 2],
                    ['cutting' => 'Lengan Panjang', 'label' => 'L', 'length_cm' => 72.0, 'width_cm' => 56.0, 'shoulder_cm' => 47.0, 'sleeve_cm' => 62.0, 'notes' => 'TB 170–178 cm · BB 68–78 kg', 'sort_order' => 3],
                    ['cutting' => 'Lengan Panjang', 'label' => 'XL', 'length_cm' => 74.0, 'width_cm' => 59.0, 'shoulder_cm' => 49.0, 'sleeve_cm' => 63.5, 'notes' => 'TB 175–183 cm · BB 78–88 kg', 'sort_order' => 4],
                    ['cutting' => 'Lengan Panjang', 'label' => 'XXL', 'length_cm' => 76.0, 'width_cm' => 62.0, 'shoulder_cm' => 51.0, 'sleeve_cm' => 65.0, 'notes' => 'TB 178–186 cm · BB 88–98 kg', 'sort_order' => 5],
                    ['cutting' => 'Lengan Panjang', 'label' => 'XXXL', 'length_cm' => 78.0, 'width_cm' => 65.0, 'shoulder_cm' => 53.0, 'sleeve_cm' => 66.0, 'notes' => 'TB >180 cm · BB 96–110 kg', 'sort_order' => 6],
                    ['cutting' => 'Lengan Pendek', 'label' => 'S', 'length_cm' => 68.0, 'width_cm' => 50.0, 'shoulder_cm' => 43.0, 'sleeve_cm' => 23.0, 'notes' => 'TB 155–165 cm · BB 48–58 kg', 'sort_order' => 7],
                    ['cutting' => 'Lengan Pendek', 'label' => 'M', 'length_cm' => 70.0, 'width_cm' => 53.0, 'shoulder_cm' => 45.0, 'sleeve_cm' => 24.0, 'notes' => 'TB 163–172 cm · BB 58–68 kg', 'sort_order' => 8],
                    ['cutting' => 'Lengan Pendek', 'label' => 'L', 'length_cm' => 72.0, 'width_cm' => 56.0, 'shoulder_cm' => 47.0, 'sleeve_cm' => 25.5, 'notes' => 'TB 170–178 cm · BB 68–78 kg', 'sort_order' => 9],
                    ['cutting' => 'Lengan Pendek', 'label' => 'XL', 'length_cm' => 74.0, 'width_cm' => 59.0, 'shoulder_cm' => 49.0, 'sleeve_cm' => 26.5, 'notes' => 'TB 175–183 cm · BB 78–88 kg', 'sort_order' => 10],
                    ['cutting' => 'Lengan Pendek', 'label' => 'XXL', 'length_cm' => 76.0, 'width_cm' => 62.0, 'shoulder_cm' => 51.0, 'sleeve_cm' => 27.5, 'notes' => 'TB 178–186 cm · BB 88–98 kg', 'sort_order' => 11],
                    ['cutting' => 'Lengan Pendek', 'label' => 'XXXL', 'length_cm' => 78.0, 'width_cm' => 65.0, 'shoulder_cm' => 53.0, 'sleeve_cm' => 28.5, 'notes' => 'TB >180 cm · BB 96–110 kg', 'sort_order' => 12],
                ],
                'variants' => [
                    ['variant_type' => 'sleeve', 'variant_name' => 'Lengan Panjang', 'stock' => 28],
                    ['variant_type' => 'sleeve', 'variant_name' => 'Lengan Pendek', 'stock' => 20],
                ],
                'motifs' => [],
            ],
            [
                'category_slug' => 'jaket',
                'name' => 'Work Jacket Arunika',
                'slug' => 'work-jacket-arunika',
                'material' => '100% Cotton Duck Canvas 12 oz (Olive Khaki · Garment Washed)',
                'description' => <<<'TEXT'
Chore work jacket bernuansa Olive Khaki dengan siluet utilitarian yang clean dan kokoh untuk aktivitas studio, lapangan, maupun kuliah harian. Menggunakan 100% Cotton Duck Canvas 12 oz yang tebal, tahan gesek, dan sudah melalui proses garment wash sehingga terasa lebih lemas dan nyaman sejak pemakaian pertama.

Spesifikasi & Detail Konstruksi:
- Bukaan depan model button-front dengan 4 kancing resin matte berwarna cokelat gelap yang kuat dan kerah kemeja klasik.
- 1 saku tempel (patch pocket) berujung bevel di dada kiri serta 2 saku tempel berukuran besar di pinggang depan untuk menyimpan buku catatan atau ponsel.
- Konstruksi jahitan double-needle topstitch di bahu, ketiak, dan tepi saku untuk daya tahan ekstra.
- Ujung lengan bermanset dengan kancing lipat agar mudah digulung rapi.

Perawatan: Cuci terpisah pada pencucian pertama, hindari pemutih, jemur tanpa diperas berlebihan, dan setrika suhu sedang.
TEXT,
                'price' => 425000,
                'stock' => 21,
                'is_featured' => false,
                'images' => [
                    ['url' => 'products/work-jacket-arunika-studio.jpg', 'alt' => 'Work Jacket Arunika warna Olive Khaki', 'sort' => 1],
                ],
                'charts' => [
                    ['cutting' => 'Relaxed Work Cut', 'label' => 'S', 'length_cm' => 66.0, 'width_cm' => 54.0, 'shoulder_cm' => 46.0, 'sleeve_cm' => 60.0, 'notes' => 'TB 158–166 cm · BB 50–60 kg', 'sort_order' => 1],
                    ['cutting' => 'Relaxed Work Cut', 'label' => 'M', 'length_cm' => 68.0, 'width_cm' => 57.0, 'shoulder_cm' => 48.0, 'sleeve_cm' => 61.5, 'notes' => 'TB 165–173 cm · BB 60–70 kg', 'sort_order' => 2],
                    ['cutting' => 'Relaxed Work Cut', 'label' => 'L', 'length_cm' => 70.0, 'width_cm' => 60.0, 'shoulder_cm' => 50.0, 'sleeve_cm' => 63.0, 'notes' => 'TB 171–179 cm · BB 70–80 kg', 'sort_order' => 3],
                    ['cutting' => 'Relaxed Work Cut', 'label' => 'XL', 'length_cm' => 72.0, 'width_cm' => 63.0, 'shoulder_cm' => 52.0, 'sleeve_cm' => 64.5, 'notes' => 'TB 176–184 cm · BB 80–90 kg', 'sort_order' => 4],
                    ['cutting' => 'Relaxed Work Cut', 'label' => 'XXL', 'length_cm' => 74.0, 'width_cm' => 66.0, 'shoulder_cm' => 54.0, 'sleeve_cm' => 66.0, 'notes' => 'TB 178–186 cm · BB 90–102 kg', 'sort_order' => 5],
                    ['cutting' => 'Relaxed Work Cut', 'label' => 'XXXL', 'length_cm' => 76.0, 'width_cm' => 69.0, 'shoulder_cm' => 56.0, 'sleeve_cm' => 67.0, 'notes' => 'TB >180 cm · BB 100–115 kg', 'sort_order' => 6],
                ],
                'variants' => [],
                'motifs' => [],
            ],
        ];
    }
}
