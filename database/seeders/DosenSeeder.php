<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Data = [
            [
                'nip' => '197104031997021001',
                'nama' => 'Prof. Dr. Husaini, SE., M.Si., Ak., CA., CRP',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197403061999032001',
                'nama' => 'Isma Coryanata, SE., M.Si., Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197605102000032001',
                'nama' => 'Dr. Nurna Aziza, SE., M.Si., Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197411202000032001',
                'nama' => 'Lisa Martiah NP, SE., M.Si., Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197504152001122001',
                'nama' => 'Nila Aprila, SE., M.Si., Ak., CA.,CRP',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197006031999031001',
                'nama' => 'Dr. Baihaqi, SE., M.Si., Ak., CA., CAPM.,ACPA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '196807281998021001',
                'nama' => 'Abdullah, SE., M.Si., Ak.,CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197502172003122001',
                'nama' => 'Dr.E. Lismawati, SE., M.Si., Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197501011999032002',
                'nama' => 'Pratana P. Midiastuty, SE., M.Si., Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197106111999032001',
                'nama' => 'Nikmah, SE., M.Si., Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197107011997022002',
                'nama' => 'Halimatusyadiah, SE., M.Si., Ak., CA.,CRA.,CRP',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197001081997021001',
                'nama' => 'Saiful, SE., M.Si., Ph.D., Ak',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197207301997022001',
                'nama' => 'Dr. Sriwidharmanely, SE., MBM, Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197212071998021001',
                'nama' => 'Eddy Suranta, SE., M.Si., Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197210041999031003',
                'nama' => 'Dr. Irwansyah, SE., M.Si., Ak., CA., CFrA., CAPM',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197103131996011001',
                'nama' => 'Dr. Fachruzzaman, SE., MDM, Ak., Asean CPA.,CertIPSAS',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197005311997022001',
                'nama' => 'Dr. Rini Indriani, SE., M.Si., Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197302031998021001',
                'nama' => 'Dr. Fadli, SE., M.Si., Ak., CA.,CRA.,CRP',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197603082000031003',
                'nama' => 'Dr. Robinson, SE., M.Si., Ak., CA',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '198203122008122003',
                'nama' => 'Dr.E. Novitasari, SE., M.Si',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '197805102005012003',
                'nama' => 'Siti Aisyah, SE., MAAC., CAP, CRP, CRMP',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '198304012009122004',
                'nama' => 'Dr. Fenny Marietza, SE., M. Ak., Cert.BV., CertIFR',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '198512222014042002',
                'nama' => 'Dri Asmawanti S, SE., M.S.Ak',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '199102262018032001',
                'nama' => 'Vika Fitranita, SE., M.Ak',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '198208202006041014',
                'nama' => 'Madani Hatta, SE., M.Si., Akt',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '198907182022031004',
                'nama' => 'Danang Adi Putra, SE.,M.Ak',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '198902022022031007',
                'nama' => 'Herawansyah, SE.,M.Ak',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '198910242023212029',
                'nama' => 'Indah OktariWijayanti, SE., M.Si., Ak',
                'email' => '-',
                'foto' => null
            ],
            [
                'nip' => '-',
                'nama' => 'Deasy Emalia, S.Ak., M.Ak',
                'email' => '-',
                'foto' => null
            ],
            
        ];
        foreach ($Data as $key => $value) {
            Dosen::create($value);
        }
    }
}
