<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{Company,Invoice,Expense,Payroll};
use Illuminate\Support\Str;

class SeedSyntheticData extends Command
{
  protected $signature = 'demo:seed-synthetic {company_id} {--months=12}';
  protected $description = 'Genera datos sintéticos (XML DIAN simulado) de ingresos, egresos y nómina';

  public function handle(){
    $company = Company::findOrFail($this->argument('company_id'));
    $months = (int)$this->option('months');

    for ($i=$months-1; $i>=0; $i--){
      $date = now()->startOfMonth()->subMonths($i);

      // Ingresos (2-5 facturas / mes)
      foreach(range(1,rand(2,5)) as $n){
        $net = rand(1_000_00, 12_000_00)/100; // 1M - 12M
        $vat = round($net*0.19,2);
        $total=$net+$vat;

        Invoice::create([
          'company_id'=>$company->id,
          'external_id'=>'FE'.rand(100,999),
          'cufe'=>Str::uuid(),
          'issue_date'=>$date->copy()->addDays(rand(0,20)),
          'due_date'=>$date->copy()->addDays(rand(25,45)),
          'customer_name'=>'Cliente '.rand(1,50),
          'customer_nit'=>'9'.rand(10000000,99999999),
          'net_amount'=>$net,'vat_amount'=>$vat,'total_amount'=>$total,
          'raw_xml'=>json_encode(['mock'=>'DIAN XML FE'])
        ]);
      }

      // Egresos (3-6)
      foreach(range(1,rand(3,6)) as $n){
        $net = rand(300_00, 5_000_00)/100; // 300k - 5M
        $vat = round($net*0.19,2);
        Expense::create([
          'company_id'=>$company->id,
          'issue_date'=>$date->copy()->addDays(rand(0,27)),
          'supplier_name'=>'Proveedor '.rand(1,40),
          'supplier_nit'=>'8'.rand(10000000,99999999),
          'category'=>fake()->randomElement(['servicios','software','arriendo','marketing','profesionales']),
          'net_amount'=>$net,'vat_amount'=>$vat,'total_amount'=>$net+$vat,
          'raw_xml'=>json_encode(['mock'=>'DIAN XML DS'])
        ]);
      }

      // Nómina (mensual)
      $employees = rand(3,15);
      $base = $employees * rand(1_200_000, 3_500_000);
      $ss   = round($base * 0.30, 2); // cargas sociales aprox.
      $ret  = round($base * 0.01, 2); // retenciones
      Payroll::updateOrCreate(
        ['company_id'=>$company->id,'period'=>$date->toDateString()],
        ['employees'=>$employees,'base_wages'=>$base,'social_security'=>$ss,'tax_withheld'=>$ret,'total'=>$base+$ss]
      );
    }

    $this->info('Datos sintéticos generados para '.$company->name);
    return Command::SUCCESS;
  }
}
