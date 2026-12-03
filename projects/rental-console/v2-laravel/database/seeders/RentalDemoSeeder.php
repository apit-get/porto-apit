<?php
// Development-only deterministic demo dataset. Never use this seeder on live data.
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RentalDemoSeeder extends Seeder
{
    public function run(): void
    {
        $adminRoleId=DB::table('roles')->where('role_key','admin')->value('id');
        $staffRoleId=DB::table('roles')->where('role_key','staff')->value('id');
        $types=DB::table('console_types')->orderBy('id')->get();
        if(!$adminRoleId || !$staffRoleId) throw new \RuntimeException('Import database/schema.sql first; admin/staff roles are required.');
        if($types->count()!==8) throw new \RuntimeException('Expected the 8 master console types from database/schema.sql.');

        $generatedAdminPassword=null;
        $users=DB::transaction(function() use($adminRoleId,$staffRoleId,$types,&$generatedAdminPassword) {
            // Make 200 fictional accounts. Only the generated demo-admin password is printed once.
            $admin=DB::table('users')->where('username','demo-admin')->first();
            if(!$admin){
                $generatedAdminPassword=bin2hex(random_bytes(24));
                $adminId=DB::table('users')->insertGetId([
                    'role_id'=>$adminRoleId,'full_name'=>'Administrator Demo','username'=>'demo-admin',
                    'email'=>'demo-admin@example.test','password_hash'=>Hash::make($generatedAdminPassword),
                    'is_active'=>1,'created_at'=>now(),'updated_at'=>now(),
                ]);
            } else { $adminId=$admin->id; }

            $userIds=[$adminId];
            for($i=1;$i<=199;$i++){
                $username=sprintf('demo-staff-%03d',$i);
                $existing=DB::table('users')->where('username',$username)->first();
                if($existing){$userIds[]=$existing->id;continue;}
                $userIds[]=DB::table('users')->insertGetId([
                    'role_id'=>$staffRoleId,'full_name'=>sprintf('Staff Simulasi %03d',$i),
                    'username'=>$username,'email'=>sprintf('staff%03d@example.test',$i),
                    'password_hash'=>Hash::make(bin2hex(random_bytes(24))),
                    'is_active'=>1,'created_at'=>now(),'updated_at'=>now(),
                ]);
            }

            // Eight master types receive 25 fictional physical units each.
            $rateByType=[];
            foreach($types as $type){
                $today=now()->toDateString();
                $rate=DB::table('rate_cards')->where('console_type_id',$type->id)->where('is_active',1)
                    ->whereDate('effective_from','<=',$today)
                    ->where(fn($q)=>$q->whereNull('effective_until')->orWhereDate('effective_until','>=',$today))
                    ->orderByDesc('effective_from')->first();
                if(!$rate){
                    $rateId=DB::table('rate_cards')->insertGetId([
                        'console_type_id'=>$type->id,'hourly_rate'=>5000,'daily_rate'=>60000,
                        'late_hourly_rate'=>5000,'deposit_amount'=>100000,'effective_from'=>$today,
                        'effective_until'=>null,'is_active'=>1,
                    ]);
                    $rate=DB::table('rate_cards')->where('id',$rateId)->first();
                }
                $rateByType[$type->id]=$rate;
            }

            $customerIds=[];
            for($i=1;$i<=200;$i++){
                $code=sprintf('DEMO-CUS-%03d',$i);
                DB::table('customers')->updateOrInsert(['customer_code'=>$code],[
                    'full_name'=>sprintf('Pelanggan Simulasi %03d',$i),
                    'phone'=>sprintf('000000%06d',$i),'email'=>sprintf('customer%03d@example.test',$i),
                    'address'=>sprintf('Alamat simulasi %03d, Kota Contoh',$i),
                    'identity_type'=>['KTP','SIM','PASSPORT'][($i-1)%3],
                    'identity_number_encrypted'=>null,
                    'identity_photo_path'=>'demo/placeholder-no-real-photo.jpg',
                    'identity_photo_mime'=>'image/jpeg','identity_photo_size'=>0,
                    'identity_verified_by'=>null,'identity_verified_at'=>null,
                    'notes'=>'Data fiktif untuk simulasi; tidak memuat identitas atau foto nyata.',
                    'created_at'=>now()->subDays($i%90),'updated_at'=>now(),
                ]);
                $customerIds[$i]=DB::table('customers')->where('customer_code',$code)->value('id');
            }

            $unitIds=[];
            for($i=1;$i<=200;$i++){
                $type=$types[intdiv($i-1,25)];
                $code=sprintf('DEMO-UNIT-%03d',$i);
                $availability=($i>=121 && $i<=180)?'rented':'available';
                DB::table('console_units')->updateOrInsert(['asset_code'=>$code],[
                    'console_type_id'=>$type->id,'serial_number'=>sprintf('DEMO-SERIAL-%04d',$i),
                    'condition_status'=>['excellent','good','fair'][($i-1)%3],
                    'availability_status'=>$availability,'purchase_date'=>now()->subMonths(6+($i%30))->toDateString(),
                    'notes'=>'Unit simulasi, bukan inventaris fisik.',
                    'created_at'=>now()->subMonths(6),'updated_at'=>now(),
                ]);
                $unitIds[$i]=DB::table('console_units')->where('asset_code',$code)->value('id');
            }

            $rentalIds=[];
            for($i=1;$i<=200;$i++){
                $customerNo=$i;
                $unitNo=$i;
                $type=$types[intdiv($unitNo-1,25)];
                $rate=$rateByType[$type->id];
                $billing=($i%2===0)?'day':'hour';
                $unitSeconds=$billing==='day'?86400:3600;
                $quantity=1+($i%5);
                $status=$i<=120?'returned':($i<=160?'active':($i<=180?'overdue':'cancelled'));
                $extraUnits=($status==='returned' && $i%3===0)?1+($i%2):0;
                $now=now();
                if($status==='returned'){
                    $returnedAt=$now->copy()->subDays(2+($i%28))->setTime(12,0);
                    $dueAt=$returnedAt->copy()->subSeconds($extraUnits*$unitSeconds);
                    $startedAt=$dueAt->copy()->subSeconds($quantity*$unitSeconds);
                } elseif($status==='active'){
                    $returnedAt=null;$startedAt=$now->copy()->subMinutes(20+($i%40));
                    $dueAt=$startedAt->copy()->addSeconds($quantity*$unitSeconds);
                } elseif($status==='overdue'){
                    $returnedAt=null;$dueAt=$now->copy()->subHours(2+($i%36));
                    $startedAt=$dueAt->copy()->subSeconds($quantity*$unitSeconds);
                } else {
                    $returnedAt=null;$startedAt=$now->copy()->subDays(4+($i%25));
                    $dueAt=$startedAt->copy()->addSeconds($quantity*$unitSeconds);
                }
                $unitRate=(float)($billing==='day'?$rate->daily_rate:$rate->hourly_rate);
                $subtotal=$status==='cancelled'?0:$unitRate*$quantity;
                $lateFee=$status==='returned'?$unitRate*$extraUnits:0;
                $grandTotal=$subtotal+$lateFee;
                $amountPaid=$status==='returned'?$grandTotal:($status==='cancelled'?0:(int)floor($grandTotal*0.3));
                $code=sprintf('DEMO-RC-2026-%04d',$i);
                $createdAt=$startedAt->copy()->subMinutes(10);
                DB::table('rentals')->updateOrInsert(['rental_code'=>$code],[
                    'customer_id'=>$customerIds[$customerNo],'created_by'=>$userIds[($i-1)%count($userIds)],
                    'started_at'=>$startedAt,'due_at'=>$dueAt,'returned_at'=>$returnedAt,
                    'rental_status'=>$status,'subtotal'=>$subtotal,'discount_amount'=>0,
                    'deposit_amount'=>$status==='cancelled'?0:$rate->deposit_amount,'late_fee'=>$lateFee,
                    'grand_total'=>$grandTotal,'amount_paid'=>$amountPaid,
                    'notes'=>'Data simulasi; bukan transaksi pelanggan nyata.',
                    'created_at'=>$createdAt,'updated_at'=>$now,
                ]);
                $rentalId=DB::table('rentals')->where('rental_code',$code)->value('id');
                $rentalIds[$i]=$rentalId;
                DB::table('rental_items')->updateOrInsert(['rental_id'=>$rentalId],[
                    'console_unit_id'=>$unitIds[$unitNo],'rate_card_id'=>$rate->id,
                    'billing_unit'=>$billing,'quantity'=>$quantity,'unit_rate'=>$unitRate,
                    'line_total'=>$subtotal,
                ]);
            }

            // 180 rentals have one payment; 20 active rentals get a second partial payment (200 rows total).
            for($i=1;$i<=200;$i++){
                $status=$i<=120?'returned':($i<=160?'active':($i<=180?'overdue':'cancelled'));
                if($status==='cancelled')continue;
                $rental=DB::table('rentals')->where('id',$rentalIds[$i])->first();
                $firstAmount=$rental->amount_paid;
                $split=($i>=121 && $i<=140);
                if($split){$firstAmount=(int)floor($rental->amount_paid*0.6);}
                $paidAt=$status==='returned'?DB::table('rentals')->where('id',$rentalIds[$i])->value('returned_at'):now()->subHours(1+($i%24));
                DB::table('payments')->updateOrInsert(['reference_number'=>sprintf('DEMO-PAY-%04d-A',$i)],[
                    'rental_id'=>$rentalIds[$i],'received_by'=>$userIds[$i%count($userIds)],
                    'payment_method'=>['cash','transfer','qris','debit'][($i-1)%4],
                    'amount'=>$firstAmount,'paid_at'=>$paidAt,'notes'=>'Pembayaran simulasi.',
                ]);
                if($split){
                    DB::table('payments')->updateOrInsert(['reference_number'=>sprintf('DEMO-PAY-%04d-B',$i)],[
                        'rental_id'=>$rentalIds[$i],'received_by'=>$userIds[($i+1)%count($userIds)],
                        'payment_method'=>['cash','transfer','qris','debit'][($i)%4],
                        'amount'=>$rental->amount_paid-$firstAmount,'paid_at'=>\Illuminate\Support\Carbon::parse($paidAt)->addMinutes(5),
                        'notes'=>'Pelunasan parsial simulasi.',
                    ]);
                }
            }

            for($i=1;$i<=200;$i++){
                $status=$i<=120?'returned':($i<=160?'active':($i<=180?'overdue':'cancelled'));
                DB::table('audit_logs')->updateOrInsert([
                    'action'=>'demo.seeded','entity_type'=>'rental','entity_id'=>$rentalIds[$i],
                ],[
                    'user_id'=>$userIds[($i-1)%count($userIds)],
                    'ip_address'=>'192.0.2.'.(10+($i%200)),
                    'details'=>json_encode(['source'=>'development seeder','status'=>$status,'sequence'=>$i],JSON_UNESCAPED_UNICODE),
                    'created_at'=>now()->subDays($i%30),
                ]);
            }
            return $userIds;
        });

        if($this->command){
            $this->command->info('Demo data ready: 200 users, customers, units, rentals, rental items, and audit logs; 200 payment records.');
            $this->command->warn('Semua nama/kontak bersifat fiktif; foto identitas hanya placeholder dan tidak ada file/foto nyata.');
            if($generatedAdminPassword){
                $this->command->line('Login demo: demo-admin');
                $this->command->line('Password demo (simpan sekarang, hanya ditampilkan saat akun dibuat): '.$generatedAdminPassword);
                $this->command->warn('Ganti password demo sebelum penggunaan bersama.');
            } else {
                $this->command->line('Akun demo-admin sudah ada; password lama dipertahankan.');
            }
        }
    }
}
