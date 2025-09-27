<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller {
  public function index(Request $req){
    $company = $req->user()->company;
    abort_unless($company, 403);

    // Agregados mensuales últimos 12m
    $from = now()->startOfMonth()->subMonths(11);
    $to   = now()->endOfMonth();

    $invoices = $company->invoices()
      ->whereBetween('issue_date',[$from,$to])
      ->selectRaw('DATE_FORMAT(issue_date,"%Y-%m-01") as m, SUM(total_amount) total, SUM(vat_amount) vat')
      ->groupBy('m')->orderBy('m')->get();

    $expenses = $company->expenses()
      ->whereBetween('issue_date',[$from,$to])
      ->selectRaw('DATE_FORMAT(issue_date,"%Y-%m-01") as m, SUM(total_amount) total, SUM(vat_amount) vat')
      ->groupBy('m')->orderBy('m')->get();

    $payrolls = $company->payrolls()
      ->whereBetween('period',[$from,$to])
      ->selectRaw('DATE_FORMAT(period,"%Y-%m-01") as m, SUM(total) total, SUM(tax_withheld) tax')
      ->groupBy('m')->orderBy('m')->get();

    // Flujo operativo: Ingresos - (Egresos + Nómina)
    // Flujo caja fiscal (simplificado): IVA cobrado - IVA pagado - retenciones nómina
    $series = collect();
    for ($i=0;$i<12;$i++){
      $month = now()->startOfMonth()->subMonths(11 - $i)->format('Y-m-01');
      $ing   = (float)($invoices->firstWhere('m',$month)->total ?? 0);
      $egr   = (float)($expenses->firstWhere('m',$month)->total ?? 0);
      $nom   = (float)($payrolls->firstWhere('m',$month)->total ?? 0);
      $ivaC  = (float)($invoices->firstWhere('m',$month)->vat ?? 0);
      $ivaP  = (float)($expenses->firstWhere('m',$month)->vat ?? 0);
      $ret   = (float)($payrolls->firstWhere('m',$month)->tax ?? 0);

      $series->push([
        'month' => $month,
        'operating_flow' => $ing - ($egr + $nom),
        'fiscal_cash_flow' => $ivaC - $ivaP - $ret,
        'ingresos' => $ing, 'egresos' => $egr, 'nomina' => $nom
      ]);
    }

    return view('dashboard', [
      'company'=>$company,
      'series'=>$series
    ]);
  }
}
