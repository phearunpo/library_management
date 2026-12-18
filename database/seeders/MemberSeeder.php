<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            ['member_code' => 'MEM-0001', 'full_name' => 'Phearun Po', 'email' => 'phearun.po@student.rupp.edu.kh', 'phone' => '+855 12 345 678', 'address' => 'Toul Kork, Phnom Penh', 'joined_at' => '2026-09-15 08:30:00'],
            ['member_code' => 'MEM-0002', 'full_name' => 'Touch Sovannareach', 'email' => 'sovannareach.touch@student.rupp.edu.kh', 'phone' => '+855 97 221 908', 'address' => 'Sen Sok, Phnom Penh', 'joined_at' => '2026-09-15 09:15:00'],
            ['member_code' => 'MEM-0003', 'full_name' => 'Phanna Phal', 'email' => 'phanna.phal@student.rupp.edu.kh', 'phone' => '+855 88 765 432', 'address' => 'Chamkarmon, Phnom Penh', 'joined_at' => '2026-10-02 10:00:00'],
            ['member_code' => 'MEM-0004', 'full_name' => 'Chhun Kakda', 'email' => 'kakda.chhun@student.rupp.edu.kh', 'phone' => '+855 11 456 789', 'address' => 'Daun Penh, Phnom Penh', 'joined_at' => '2026-10-10 14:20:00'],
            ['member_code' => 'MEM-0005', 'full_name' => 'Tep Panhasak', 'email' => 'panhasak.tep@student.rupp.edu.kh', 'phone' => '+855 16 554 320', 'address' => 'Meanchey, Phnom Penh', 'joined_at' => '2026-10-21 11:05:00'],
            ['member_code' => 'MEM-0006', 'full_name' => 'Nim Cheyseth', 'email' => 'cheyseth.nim@student.rupp.edu.kh', 'phone' => '+855 12 889 412', 'address' => 'Russey Keo, Phnom Penh', 'joined_at' => '2026-10-24 08:45:00'],
            ['member_code' => 'MEM-0007', 'full_name' => 'Thet Englang', 'email' => 'englang.thet@student.rupp.edu.kh', 'phone' => '+855 96 441 723', 'address' => 'Toul Kork, Phnom Penh', 'joined_at' => '2026-10-25 13:30:00'],
            ['member_code' => 'MEM-0008', 'full_name' => 'Sievminh Pet', 'email' => 'sievminh.pet@student.rupp.edu.kh', 'phone' => '+855 15 332 109', 'address' => 'Por Senchey, Phnom Penh', 'joined_at' => '2026-10-28 09:00:00'],
            ['member_code' => 'MEM-0009', 'full_name' => 'Teng Meng Houy', 'email' => 'menghouy.teng@student.rupp.edu.kh', 'phone' => '+855 17 612 845', 'address' => 'Boeng Keng Kang, Phnom Penh', 'joined_at' => '2026-11-01 10:15:00'],
            ['member_code' => 'MEM-0010', 'full_name' => 'Tol Mengkorng', 'email' => 'mengkorng.tol@student.rupp.edu.kh', 'phone' => '+855 92 508 776', 'address' => 'Chroy Changvar, Phnom Penh', 'joined_at' => '2026-11-03 15:40:00'],
            ['member_code' => 'MEM-0011', 'full_name' => 'PichRith Rothana', 'email' => 'rothana.pichrith@student.rupp.edu.kh', 'phone' => '+855 86 901 234', 'address' => 'Chbar Ampov, Phnom Penh', 'joined_at' => '2026-11-05 08:20:00'],
            ['member_code' => 'MEM-0012', 'full_name' => 'Thin SoVuthy', 'email' => 'sovuthy.thin@student.rupp.edu.kh', 'phone' => '+855 10 778 901', 'address' => 'Sen Sok, Phnom Penh', 'joined_at' => '2026-11-07 11:30:00'],
            ['member_code' => 'MEM-0013', 'full_name' => 'Ouk Chenda', 'email' => 'chenda.ouk@student.rupp.edu.kh', 'phone' => '+855 98 234 561', 'address' => '7 Makara, Phnom Penh', 'joined_at' => '2026-11-09 14:00:00'],
            ['member_code' => 'MEM-0014', 'full_name' => 'Tep Sovann', 'email' => 'sovann.tep@student.rupp.edu.kh', 'phone' => '+855 78 654 321', 'address' => 'Toul Kork, Phnom Penh', 'joined_at' => '2026-11-11 09:50:00'],
            ['member_code' => 'MEM-0015', 'full_name' => 'Khorn Sreypov', 'email' => 'sreypov.khorn@student.rupp.edu.kh', 'phone' => '+855 69 512 390', 'address' => 'Dangkor, Phnom Penh', 'joined_at' => '2026-11-13 10:10:00'],
            ['member_code' => 'MEM-0016', 'full_name' => 'Yim Bunthoeun', 'email' => 'bunthoeun.yim@student.rupp.edu.kh', 'phone' => '+855 12 409 876', 'address' => 'Meanchey, Phnom Penh', 'joined_at' => '2026-11-15 16:05:00'],
            ['member_code' => 'MEM-0017', 'full_name' => 'Mao Kunthea', 'email' => 'kunthea.mao@student.rupp.edu.kh', 'phone' => '+855 93 678 120', 'address' => 'Chamkarmon, Phnom Penh', 'joined_at' => '2026-11-17 08:40:00'],
            ['member_code' => 'MEM-0018', 'full_name' => 'Chhay Narith', 'email' => 'narith.chhay@student.rupp.edu.kh', 'phone' => '+855 77 812 345', 'address' => 'Sen Sok, Phnom Penh', 'joined_at' => '2026-11-19 13:20:00'],
            ['member_code' => 'MEM-0019', 'full_name' => 'Prak Channy', 'email' => 'channy.prak@student.rupp.edu.kh', 'phone' => '+855 81 234 998', 'address' => 'Daun Penh, Phnom Penh', 'joined_at' => '2026-11-21 09:30:00'],
            ['member_code' => 'MEM-0020', 'full_name' => 'Sam Pheakdey', 'email' => 'pheakdey.sam@student.rupp.edu.kh', 'phone' => '+855 16 908 441', 'address' => 'Toul Kork, Phnom Penh', 'joined_at' => '2026-11-24 11:45:00'],
        ];

        foreach ($members as $member) {
            Member::updateOrCreate(['member_code' => $member['member_code']], $member);
        }
    }
}
