<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData = [

            // AKUN MAHASISWA
            [
                'name' => 'ANISA PUTRI SIGALINGGING',
                'username' => 'C1C021001',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021001')
            ],
            [
                'name' => 'RIZKA AULIA',
                'username' => 'C1C021002',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021002')
            ],
            [
                'name' => 'NURHALIZA',
                'username' => 'C1C021003',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021003')
            ],
            [
                'name' => 'DEA APRILIA DAMAYANTI',
                'username' => 'C1C021004',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021004')
            ],
            [
                'name' => 'ARSYANDA FIKIZA',
                'username' => 'C1C021005',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021005')
            ],
            [
                'name' => 'SAUDAH',
                'username' => 'C1C021006',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021006')
            ],
            [
                'name' => 'YONI SASKIA',
                'username' => 'C1C021007',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021007')
            ],
            [
                'name' => 'RIA NINGSIH',
                'username' => 'C1C021008',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021008')
            ],
            [
                'name' => 'RAUDATUZZAHRA',
                'username' => 'C1C021009',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021009')
            ],
            [
                'name' => 'SINTIA DEWI SARTIKA',
                'username' => 'C1C021010',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021010')
            ],
            [
                'name' => 'RISKA WIDDIA NINGSI',
                'username' => 'C1C021011',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021011')
            ],
            [
                'name' => 'SUSILO BUDI DARMAWAN',
                'username' => 'C1C021012',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021012')
            ],
            [
                'name' => 'ATIKA DYAH DAMAYANI',
                'username' => 'C1C021013',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021013')
            ],
            [
                'name' => 'LISDA RIAYANTI SITANGGANG',
                'username' => 'C1C021014',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021014')
            ],
            [
                'name' => 'AMANDA PUTRI DWI ANJANI',
                'username' => 'C1C021015',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021015')
            ],
            [
                'name' => 'ILHAM ANUGRAH',
                'username' => 'C1C021016',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021016')
            ],
            [
                'name' => 'DIAN PRATIWI',
                'username' => 'C1C021017',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021017')
            ],
            [
                'name' => 'MANTINI KRISWANTI',
                'username' => 'C1C021018',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021018')
            ],
            [
                'name' => 'ALESIA MARYANDA PUTRI',
                'username' => 'C1C021019',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021019')
            ],
            [
                'name' => 'RISKI ESLIANI',
                'username' => 'C1C021020',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021020')
            ],
            [
                'name' => 'SHAFIRA ZAHWA ANANTHA',
                'username' => 'C1C021021',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021021')
            ],
            [
                'name' => 'SARI PUSPITA DEWI',
                'username' => 'C1C021022',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021022')
            ],
            [
                'name' => 'WIKA PEBRIANA',
                'username' => 'C1C021023',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021023')
            ],
            [
                'name' => 'REVA IRIANI',
                'username' => 'C1C021024',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021024')
            ],
            [
                'name' => 'NABIL MUNIF',
                'username' => 'C1C021025',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021025')
            ],
            [
                'name' => 'RONESA MULIANA BERUTU',
                'username' => 'C1C021026',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021026')
            ],
            [
                'name' => 'SARA NOPRIANI',
                'username' => 'C1C021027',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021027')
            ],
            [
                'name' => 'JUMINTEN WULANDARI',
                'username' => 'C1C021028',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021028')
            ],
            [
                'name' => 'AGUS RAHMAT',
                'username' => 'C1C021029',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021029')
            ],
            [
                'name' => 'FINA DWITA MANDA SARI',
                'username' => 'C1C021030',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021030')
            ],
            [
                'name' => 'MARCELLA PUTRI LOVITA',
                'username' => 'C1C021031',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021031')
            ],
            [
                'name' => 'NADIA LAILATUL ISNAINI',
                'username' => 'C1C021032',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021032')
            ],
            [
                'name' => 'AMANDA DWI LESTARI',
                'username' => 'C1C021033',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021033')
            ],
            [
                'name' => 'ATIKAH SRI ANGGRAINI',
                'username' => 'C1C021034',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021034')
            ],
            [
                'name' => 'DEA PUTRI RAHMAYANTI',
                'username' => 'C1C021035',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021035')
            ],
            [
                'name' => 'MUHAMMAD ARMAN',
                'username' => 'C1C021036',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021036')
            ],
            [
                'name' => 'RISKI AULIA INDRIANI',
                'username' => 'C1C021037',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021037')
            ],
            [
                'name' => 'MUHAMMAD FARHAN',
                'username' => 'C1C021038',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021038')
            ],
            [
                'name' => 'MUHAMMAD FADLI',
                'username' => 'C1C021039',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021039')
            ],
            [
                'name' => 'RAHMA WATI',
                'username' => 'C1C021040',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021040')
            ],
            [
                'name' => 'MOHAMAD IKHSAN',
                'username' => 'C1C021041',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021041')
            ],
            [
                'name' => 'WULIDA OKTIHANDANI',
                'username' => 'C1C021042',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021042')
            ],
            [
                'name' => 'CHEERY ASASI',
                'username' => 'C1C021043',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021043')
            ],
            [
                'name' => 'NYIMAS NISPU SAHARANI',
                'username' => 'C1C021044',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021044')
            ],
            [
                'name' => 'LAURENSIUS STEVEN ROY MALAU',
                'username' => 'C1C021045',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021045')
            ],
            [
                'name' => 'KAMIL ADINATA',
                'username' => 'C1C021046',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021046')
            ],
            [
                'name' => 'YOLANDA ANJAR WULAN',
                'username' => 'C1C021047',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021047')
            ],
            [
                'name' => 'NURUL QOMARIAH',
                'username' => 'C1C021048',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021048')
            ],
            [
                'name' => 'WINCE OLTA SARI',
                'username' => 'C1C021049',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021049')
            ],
            [
                'name' => 'KALINDRA NATA',
                'username' => 'C1C021050',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021050')
            ],
            [
                'name' => 'FADILA CAHYA FARHANI',
                'username' => 'C1C021051',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021051')
            ],
            [
                'name' => 'INDRI SATRIA',
                'username' => 'C1C021052',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021052')
            ],
            [
                'name' => 'VERA PUJI LESTARI',
                'username' => 'C1C021053',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021053')
            ],
            [
                'name' => 'ANDIRA',
                'username' => 'C1C021054',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021054')
            ],
            [
                'name' => 'SHOLEHA KURNIA DIFITRI',
                'username' => 'C1C021055',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021055')
            ],
            [
                'name' => 'MUHAMMAD GHUFRAN FADLI',
                'username' => 'C1C021056',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021056')
            ],
            [
                'name' => 'VALENTINA SIMATUPANG',
                'username' => 'C1C021057',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021057')
            ],
            [
                'name' => 'REIZHA DWI OKTAVIANDRA',
                'username' => 'C1C021058',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021058')
            ],
            [
                'name' => 'PUTRI AYSAH',
                'username' => 'C1C021059',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021059')
            ],
            [
                'name' => 'ALEKA PERTI JENIA',
                'username' => 'C1C021060',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021060')
            ],
            
            [
                'name' => 'ARSITA DYAH KUSUMA HADELLY',
                'username' => 'C1C021061',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021061')
            ],
            [
                'name' => 'IZZA AULIA RACHMADINA',
                'username' => 'C1C021062',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021062')
            ],
            [
                'name' => 'MAGRIAN APRIANSYAH',
                'username' => 'C1C021063',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021063')
            ],
            [
                'name' => 'RIZKA KHAIRANI',
                'username' => 'C1C021064',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021064')
            ],
            [
                'name' => 'DEA NATRILIA',
                'username' => 'C1C021065',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021065')
            ],
            [
                'name' => 'MEISY HASANAH',
                'username' => 'C1C021066',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021066')
            ],
            [
                'name' => 'DIMAS SANTOSO',
                'username' => 'C1C021067',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021067')
            ],
            [
                'name' => 'MELIN VAIRA HASWAN',
                'username' => 'C1C021068',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021068')
            ],
            [
                'name' => 'WIKE VIADOLA HELMALIA NISA',
                'username' => 'C1C021069',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021069')
            ],
            [
                'name' => 'NANDA PUTRI YURICO',
                'username' => 'C1C021070',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021070')
            ],
            [
                'name' => 'RAHAYU AMMELDIANA',
                'username' => 'C1C021071',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021071')
            ],
            [
                'name' => 'MUHAMMAD FASHA RADYA',
                'username' => 'C1C021072',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021072')
            ],
            [
                'name' => 'MUHAMMAD FAREL MAEZA',
                'username' => 'C1C021073',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021073')
            ],
            [
                'name' => 'REZA ARISKA',
                'username' => 'C1C021074',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021074')
            ],
            [
                'name' => 'VINNA VERONIKA CACA PUTRI',
                'username' => 'C1C021076',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021076')
            ],
            [
                'name' => 'PUTRI WULAN SARI',
                'username' => 'C1C021077',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021077')
            ],
            [
                'name' => 'ASA TRI ALVINDO',
                'username' => 'C1C021078',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021078')
            ],
            [
                'name' => 'ALIF THAREQ AZIZ',
                'username' => 'C1C021079',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021079')
            ],
            [
                'name' => 'NADIA ELVITA SARI',
                'username' => 'C1C021080',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021080')
            ],
            [
                'name' => 'HENNY YUNITA SIHITE',
                'username' => 'C1C021081',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021081')
            ],
            [
                'name' => 'DIO TIMANTA',
                'username' => 'C1C021082',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021082')
            ],
            [
                'name' => 'WULAN SARI',
                'username' => 'C1C021083',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021083')
            ],
            [
                'name' => 'ROHMAWATI QOFI AH',
                'username' => 'C1C021084',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021084')
            ],
            [
                'name' => 'NADIA ARSHANTY NUGROHO',
                'username' => 'C1C021085',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021085')
            ],
            [
                'name' => 'LINA YULIANTI',
                'username' => 'C1C021086',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021086')
            ],
            [
                'name' => 'HARA TIARA PAKPAHAN',
                'username' => 'C1C021087',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021087')
            ],
            [
                'name' => 'TAZA DARFIKA PUTRI',
                'username' => 'C1C021088',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021088')
            ],
            [
                'name' => 'BUNGA KARUNIA PUTRI',
                'username' => 'C1C021089',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021089')
            ],
            [
                'name' => 'FITRIA NUR INDAH LESTARI',
                'username' => 'C1C021090',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021090')
            ],
            [
                'name' => 'FADILAH DHIYA ANGGRAINI',
                'username' => 'C1C021091',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021091')
            ],
            [
                'name' => 'BONI OKTORA',
                'username' => 'C1C021092',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021092')
            ],
            [
                'name' => 'YELISA FEBIANA',
                'username' => 'C1C021093',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021093')
            ],
            [
                'name' => 'SEPTI ANJELLI',
                'username' => 'C1C021094',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021094')
            ],
            [
                'name' => 'ALIS AKBAR',
                'username' => 'C1C021095',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021095')
            ],
            [
                'name' => 'NABILA FAIZAH AZ-ZAHARA',
                'username' => 'C1C021096',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021096')
            ],
            [
                'name' => 'ROSMELI ULI. S',
                'username' => 'C1C021097',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021097')
            ],
            [
                'name' => 'SANYYAH NUR ADILLA',
                'username' => 'C1C021098',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021098')
            ],
            [
                'name' => 'DEA AMELLIA KARTIKA DEWI',
                'username' => 'C1C021099',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021099')
            ],
            [
                'name' => 'DINI PABELLA',
                'username' => 'C1C021100',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021100')
            ],
            [
                'name' => 'TRIA ADELINA SIANTURI',
                'username' => 'C1C021101',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021101')
            ],
            [
                'name' => 'ALIFAH DINA ANDRINI',
                'username' => 'C1C021102',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021102')
            ],
            [
                'name' => 'SERUNI ALPINA',
                'username' => 'C1C021103',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021103')
            ],
            [
                'name' => 'NADIFA MAHARANI SAFITRI',
                'username' => 'C1C021104',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021104')
            ],
            [
                'name' => 'MEYDICA INDAH KURNIA',
                'username' => 'C1C021105',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021105')
            ],
            [
                'name' => 'GHIA AMANDA RISKA PABELA',
                'username' => 'C1C021106',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021106')
            ],
            [
                'name' => 'LINA NABILAH DAULAY',
                'username' => 'C1C021107',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021107')
            ],
            [
                'name' => 'RIKA ARTIKA',
                'username' => 'C1C021108',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021108')
            ],
            [
                'name' => 'SULTAN HABIB',
                'username' => 'C1C021109',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021109')
            ],
            [
                'name' => 'DEA MARSELI',
                'username' => 'C1C021110',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021110')
            ],
            [
                'name' => 'RINDI EXI PUTRA',
                'username' => 'C1C021111',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021111')
            ],
            [
                'name' => 'NOVERIZA PUSPARANI',
                'username' => 'C1C021112',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021112')
            ],
            [
                'name' => 'NATASYA GABRIELLA TAMBUNAN',
                'username' => 'C1C021113',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021113')
            ],
            [
                'name' => 'YONA ARISKA SIMARMATA',
                'username' => 'C1C021114',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021114')
            ],
            [
                'name' => 'WISA LUSIARNI',
                'username' => 'C1C021115',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021115')
            ],
            [
                'name' => 'IMAM HAZAZI PRAYOGA',
                'username' => 'C1C021116',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021116')
            ],
            [
                'name' => 'NOVERINA ANGRAINI',
                'username' => 'C1C021117',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021117')
            ],
            [
                'name' => 'ELIZABET SITORUS',
                'username' => 'C1C021118',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021118')
            ],
            [
                'name' => 'YUNI ANDERIANI',
                'username' => 'C1C021119',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021119')
            ],
            [
                'name' => 'PUTRA WIRA LEGAWA',
                'username' => 'C1C021120',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021120')
            ],
        
            [
                'name' => 'ANNISA SEKAR AYU',
                'username' => 'C1C021121',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021121')
            ],
            [
                'name' => 'DINI ANGGRAINI',
                'username' => 'C1C021122',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021122')
            ],
            [
                'name' => 'TIARA OLIVIA',
                'username' => 'C1C021123',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021123')
            ],
            [
                'name' => 'TIARA OCTA FHATIANA',
                'username' => 'C1C021124',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021124')
            ],
            [
                'name' => 'SIDIQ NURIKSAN',
                'username' => 'C1C021125',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021125')
            ],
            [
                'name' => 'DEA PUTRIASARI',
                'username' => 'C1C021126',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021126')
            ],
            [
                'name' => 'LULUS PUTRI ASTRIANI BATU JATI JAJAR',
                'username' => 'C1C021127',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021127')
            ],
            [
                'name' => 'FEMI BERNICA',
                'username' => 'C1C021128',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021128')
            ],
            [
                'name' => 'MUTIA SALSABILAH',
                'username' => 'C1C021129',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021129')
            ],
            [
                'name' => 'RAYESH RASENDRIYA RAHMAN',
                'username' => 'C1C021130',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021130')
            ],
            [
                'name' => 'RANI RAFAILTA PURBA',
                'username' => 'C1C021131',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021131')
            ],
            [
                'name' => 'ASYURAH AYU KRISTALINA',
                'username' => 'C1C021132',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021132')
            ],
            [
                'name' => 'LOIS LOVELY SARUMPAET',
                'username' => 'C1C021133',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021133')
            ],
            [
                'name' => 'BETA VEMI APRILIA',
                'username' => 'C1C021134',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021134')
            ],
            [
                'name' => 'ANJANI AVILIANI PUTRI',
                'username' => 'C1C021135',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021135')
            ],
            [
                'name' => 'ZENNY PIDOLLA PUTRI',
                'username' => 'C1C021136',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021136')
            ],
            [
                'name' => 'KAYLA DINDA ALFANI',
                'username' => 'C1C021137',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021137')
            ],
            [
                'name' => 'KARTIKA RABBANI',
                'username' => 'C1C021138',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021138')
            ],
            [
                'name' => 'SYALSABILLA NASYWA MAHARANI',
                'username' => 'C1C021139',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021139')
            ],
            [
                'name' => 'ANISYAH EKA MANDIRI',
                'username' => 'C1C021140',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021140')
            ],
            [
                'name' => 'HIDAYAH KARANGSIH',
                'username' => 'C1C021141',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021141')
            ],
            [
                'name' => 'RENDHI MAISI OFTARI',
                'username' => 'C1C021142',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021142')
            ],
            [
                'name' => 'AFINA FRESELIA',
                'username' => 'C1C021143',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021143')
            ],
            [
                'name' => 'SULTAN PAMUJI',
                'username' => 'C1C021144',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021144')
            ],
            [
                'name' => 'KUNTUM RAHMIATI',
                'username' => 'C1C021145',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021145')
            ],
            [
                'name' => 'GINA NUR ALIA',
                'username' => 'C1C021146',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021146')
            ],
            [
                'name' => 'MODESTA YUSTINA MATE',
                'username' => 'C1C021147',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021147')
            ],
            [
                'name' => 'MUHAMMAD HIDAYATULLAH',
                'username' => 'C1C021148',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021148')
            ],
            [
                'name' => 'AKBAR ALZI ANUGRAH',
                'username' => 'C1C021149',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021149')
            ],
            [
                'name' => 'RIFKY GENTA UTAMA',
                'username' => 'C1C021150',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021150')
            ],
            [
                'name' => 'MUHAMMAD IQBAL',
                'username' => 'C1C021151',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021151')
            ],
            [
                'name' => 'NURYADI',
                'username' => 'C1C021152',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021152')
            ],
            [
                'name' => 'CANTIKA MAHARANI',
                'username' => 'C1C021153',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021153')
            ],
            [
                'name' => 'RANGGA AFRIANSYAH',
                'username' => 'C1C021154',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021154')
            ],
            [
                'name' => 'VERONICA BR WARUWU',
                'username' => 'C1C021155',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021155')
            ],
            [
                'name' => 'DINDA RAHMALITA',
                'username' => 'C1C021156',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021156')
            ],
            [
                'name' => 'ILHAM FIKRIADI',
                'username' => 'C1C021157',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021157')
            ],
            [
                'name' => 'IMMANUEL LOUREN SITORUS',
                'username' => 'C1C021158',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021158')
            ],
            [
                'name' => 'FITRI ANDRI YANI',
                'username' => 'C1C021159',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021159')
            ],
            [
                'name' => 'RENDI HEDIANSYAH PUTRA',
                'username' => 'C1C021160',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021160')
            ],
            [
                'name' => 'BRILLIANT VISKO SALASYAH',
                'username' => 'C1C021161',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021161')
            ],
            [
                'name' => 'TAMARA PUTRI AMARSI',
                'username' => 'C1C021162',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021162')
            ],
            [
                'name' => 'BERLY KARTIKA PUSPITA SARI',
                'username' => 'C1C021163',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021163')
            ],
            [
                'name' => 'ALIIFA OKTARI ZULIANA',
                'username' => 'C1C021164',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021164')
            ],
            [
                'name' => 'FITRIA OKTAVIANI PUTRI',
                'username' => 'C1C021165',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021165')
            ],
            [
                'name' => 'DIANA NOVIANTI',
                'username' => 'C1C021166',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021166')
            ],
            [
                'name' => 'RAHMA MULYA SARI',
                'username' => 'C1C021167',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021167')
            ],
            [
                'name' => 'PUTRI SRI MULYANI',
                'username' => 'C1C021168',
                'role' => 'mahasiswa',
                'password' => bcrypt('C1C021168')
            ],

            // AKUN DOSEN
            [
                'name' => 'Prof. Dr. Husaini, SE., M.Si., Ak., CA., CRP',
                'username' => '197104031997021001',
                'role' => 'dosen',
                'password' => bcrypt('123456')
            ],
            [
                'name' => 'Isma Coryanata, SE., M.Si., Ak., CA',
                'username' => '197403061999032001',
                'role' => 'dosen',
                'password' => bcrypt('197403061999032001')
            ],
            [
                'name' => 'Dr. Nurna Aziza, SE., M.Si., Ak., CA',
                'username' => '197605102000032001',
                'role' => 'dosen',
                'password' => bcrypt('197605102000032001')
            ],
            [
                'name' => 'Lisa Martiah NP, SE., M.Si., Ak., CA',
                'username' => '197411202000032001',
                'role' => 'dosen',
                'password' => bcrypt('197411202000032001')
            ],
            [
                'name' => 'Nila Aprila, SE., M.Si., Ak., CA.,CRP',
                'username' => '197504152001122001',
                'role' => 'dosen',
                'password' => bcrypt('197504152001122001')
            ],
            [
                'name' => 'Dr. Baihaqi, SE., M.Si., Ak., CA., CAPM.,ACPA',
                'username' => '197006031999031001',
                'role' => 'dosen',
                'password' => bcrypt('197006031999031001')
            ],
            [
                'name' => 'Abdullah, SE., M.Si., Ak.,CA',
                'username' => '196807281998021001',
                'role' => 'dosen',
                'password' => bcrypt('196807281998021001')
            ],
            [
                'name' => 'Dr.E. Lismawati, SE., M.Si., Ak., CA',
                'username' => '197502172003122001',
                'role' => 'dosen',
                'password' => bcrypt('197502172003122001')
            ],
            [
                'name' => 'Pratana P. Midiastuty, SE., M.Si., Ak., CA',
                'username' => '197501011999032002',
                'role' => 'dosen',
                'password' => bcrypt('197501011999032002')
            ],
            [
                'name' => 'Nikmah, SE., M.Si., Ak., CA',
                'username' => '197106111999032001',
                'role' => 'dosen',
                'password' => bcrypt('197106111999032001')
            ],
            [
                'name' => 'Halimatusyadiah, SE., M.Si., Ak., CA.,CRA.,CRP',
                'username' => '197107011997022002',
                'role' => 'dosen',
                'password' => bcrypt('197107011997022002')
            ],
            [
                'name' => 'Saiful, SE., M.Si., Ph.D., Ak',
                'username' => '197001081997021001',
                'role' => 'dosen',
                'password' => bcrypt('197001081997021001')
            ],
            [
                'name' => 'Dr. Sriwidharmanely, SE., MBM, Ak., CA',
                'username' => '197207301997022001',
                'role' => 'dosen',
                'password' => bcrypt('197207301997022001')
            ],
            [
                'name' => 'Eddy Suranta, SE., M.Si., Ak., CA',
                'username' => '197212071998021001',
                'role' => 'dosen',
                'password' => bcrypt('197212071998021001')
            ],
            [
                'name' => 'Dr. Irwansyah, SE., M.Si., Ak., CA., CFrA., CAPM',
                'username' => '197210041999031003',
                'role' => 'dosen',
                'password' => bcrypt('197210041999031003')
            ],
            [
                'name' => 'Dr. Fachruzzaman, SE., MDM, Ak., Asean CPA.,CertIPSAS',
                'username' => '197103131996011001',
                'role' => 'dosen',
                'password' => bcrypt('197103131996011001')
            ],
            [
                'name' => 'Dr. Rini Indriani, SE., M.Si., Ak., CA',
                'username' => '197005311997022001',
                'role' => 'dosen',
                'password' => bcrypt('197005311997022001')
            ],
            [
                'name' => 'Dr. Fadli, SE., M.Si., Ak., CA.,CRA.,CRP',
                'username' => '197302031998021001',
                'role' => 'dosen',
                'password' => bcrypt('197302031998021001')
            ],
            [
                'name' => 'Dr. Robinson, SE., M.Si., Ak., CA',
                'username' => '197603082000031003',
                'role' => 'dosen',
                'password' => bcrypt('197603082000031003')
            ],
            [
                'name' => 'Dr.E. Novitasari, SE., M.Si',
                'username' => '198203122008122003',
                'role' => 'dosen',
                'password' => bcrypt('198203122008122003')
            ],
            [
                'name' => 'Siti Aisyah, SE., MAAC., CAP, CRP, CRMP',
                'username' => '197805102005012003',
                'role' => 'dosen',
                'password' => bcrypt('197805102005012003')
            ],
            [
                'name' => 'Dr. Fenny Marietza, SE., M. Ak., Cert.BV., CertIFR',
                'username' => '198304012009122004',
                'role' => 'dosen',
                'password' => bcrypt('198304012009122004')
            ],
            [
                'name' => 'Dri Asmawanti S, SE., M.S.Ak',
                'username' => '198512222014042002',
                'role' => 'dosen',
                'password' => bcrypt('198512222014042002')
            ],
            [
                'name' => 'Vika Fitranita, SE., M.Ak',
                'username' => '199102262018032001',
                'role' => 'dosen',
                'password' => bcrypt('199102262018032001')
            ],
            [
                'name' => 'Madani Hatta, SE., M.Si., Akt',
                'username' => '198208202006041014',
                'role' => 'dosen',
                'password' => bcrypt('198208202006041014')
            ],
            [
                'name' => 'Danang Adi Putra, SE.,M.Ak',
                'username' => '198907182022031004',
                'role' => 'dosen',
                'password' => bcrypt('198907182022031004')
            ],
            [
                'name' => 'Herawansyah, SE.,M.Ak',
                'username' => '198902022022031007',
                'role' => 'dosen',
                'password' => bcrypt('198902022022031007')
            ],
            [
                'name' => 'Indah OktariWijayanti, SE., M.Si., Ak',
                'username' => '198910242023212029',
                'role' => 'dosen',
                'password' => bcrypt('198910242023212029')
            ],
            [
                'name' => 'Deasy Emalia, S.Ak., M.Ak',
                'username' => '0',
                'role' => 'dosen',
                'password' => bcrypt('12345678')
            ],


            // AKUN ADMIN
            [
                'name' => 'Kaprodi',
                'username' => 'Admin01',
                'role' => 'admin',
                'password' => bcrypt('123456')
            ]
        ];
        foreach ($userData as $key => $value) {
            User::create($value);
        }
    }
}