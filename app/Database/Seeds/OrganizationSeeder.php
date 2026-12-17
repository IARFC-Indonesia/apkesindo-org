<?php

namespace App\Database\Seeds;

use App\Models\OrganizationGroupModel;
use App\Models\OrganizationPositionModel;
use CodeIgniter\Database\Seeder;

/**
 * Susunan pengurus awal dari situs WordPress lama.
 *
 * Hanya mengisi tabel yang masih kosong, sehingga perubahan admin tidak ditimpa.
 */
class OrganizationSeeder extends Seeder
{
    public function run()
    {
        $groupModel    = new OrganizationGroupModel();
        $positionModel = new OrganizationPositionModel();

        if ($groupModel->countAllResults() > 0) {
            return;
        }

        $groupOrder = 0;

        foreach ($this->definitions() as $group => $positions) {
            $order   = 0;
            $groupId = $groupModel->insert([
                'name'          => $group,
                'cards_per_row' => $group === 'Pengurus Inti' ? 2 : 3,
                'sort_order'    => ++$groupOrder,
            ]);

            foreach ($positions as $name => $members) {
                $positionModel->insert([
                    'group_id'   => $groupId,
                    'name'       => $name,
                    'members'    => implode("\n", $members),
                    'sort_order' => ++$order,
                ]);
            }
        }
    }

    /**
     * @return array<string, array<string, list<string>>> Kelompok => jabatan => daftar nama.
     */
    private function definitions(): array
    {
        return [
            'Dewan' => [
                'Dewan Kehormatan'      => ['Prof. Dr. K.H. Didin Hafidhuddin, MS.*', 'Prof. K.H. Muhammad Sirajuddin Syamsuddin, M.A., Ph.D.*'],
                'Ketua Dewan Pembina'   => ['Elsa Febiola Aryanti, S.E., MSCIS., M.M.'],
                'Anggota Dewan Pembina' => ['Aidil Akbar Madjid, M.B.A., CFE, RIFA, RFC', 'Muhammad Gunawan Yasni, S.E.Ak., M.M., CIFA, FIIS', 'Dr. Dede Abdul Fatah, S.H.I., M.Si.'],
            ],
            'Pengurus Inti' => [
                'Ketua Umum'          => ['Aggi Nauval Guntur S, S.E., M.Si.'],
                'Wakil Ketua Umum'    => ['Muhammad Kharisma, S.E., RFC'],
                'Sekretaris Jenderal' => ['Dea Aryandhana Mulyana Haris, S.AB., M.E., QWP., RIFA'],
                'Bendahara Umum'      => ['Yaser Taufik Syamlan, M.E., CIFP, RIFA'],
            ],
            'Ketua Bidang' => [
                'Organisasi'                        => ['Farizy Yunaz, S.E., Ak., M.Ak., CPA, CFP, RFA, RIFA.'],
                'Sosialisasi Kemasyarakatan'        => ['Reza Oskar, S.E., M.M., RIFA'],
                'Hukum dan Kepatuhan Anggota'       => ['Bareyn Mochaddin, S.Sy., M.H., RIFA, RFA'],
                'Penelitian dan Pengembangan'       => ['Umuluddin Nurul Fakhri, S.Si., M.E., RIFA, (Cand) Ph.D.'],
                'Kajian Ekonomi dan Keuangan Islam' => ['M. Adz Dzahabie, BA., RIFA'],
                'Kajian Zakat, Sedekah dan Wakaf'   => ['M. Iqbal Askia, Lc., M.E.'],
                'Inovasi Digital'                   => ['Rama Yurindra, CFP, CIB, AEPP'],
            ],
        ];
    }
}
