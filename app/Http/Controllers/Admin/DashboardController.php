<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class DashboardController extends Controller
{
    private $title = 'Dashboard';
    private $subtitle = 'Halaman dashboard';
    private $app = 'dashboard';
    private $idh = 'dashboard';

    public function root()
    {
        return redirect(config('app.admin_url').'/dashboard');
    }

    public function index()
    {
        $count = [
            // 'service' => DB::table('tbl_service')->count(),
            // 'portfolio' => DB::table('tbl_portfolio')->count(),
            // 'team' => DB::table('tbl_team')->count(),
            // 'message' => DB::table('tbl_message')->count(),
            // 'recipient' => DB::table('tbl_recipient')->count(),
        ];

        $data = [
            'app' => $this->app,
            'idh' => $this->idh,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'count' => $count
        ];

        return view('admin.pages.dashboard', $data);
    }

    public function getDiskInfo()
    {
        $total = 5000; // Total of usable disk space (MB)
        $homedir = config('app.home');
        $process = Process::fromShellCommandline("du -sc ".$homedir." | awk 'NR==1 { print $1 }'");
        $process->run();
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        $output = $process->getOutput();
        $result = str_replace("\n", '', $output);
        $result = (int) $result / 1000;

        return response()->json([
            'dipakai' => number_format($result, 0, ',', '.'),
            'sisa' => number_format($total - $result, 0, ',', '.'),
            'raw' => [
                'dipakai' => $result,
                'sisa' => $total - $result,
            ],
        ]);
    }
}
