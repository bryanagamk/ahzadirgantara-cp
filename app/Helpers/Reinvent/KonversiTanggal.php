<?php

namespace App\Helpers\Reinvent;

use DateTime;

class KonversiTanggal
{
    public static function SlashKeDash($tanggal)
    {
        $date = DateTime::createFromFormat('d/m/Y H:i', $tanggal);
        return $date->format('Y-m-d H:i:s');
    }

    public static function SlashKeDashTanpaWaktu($tanggal)
    {
        $date = DateTime::createFromFormat('d/m/Y', $tanggal);
        return $date->format('Y-m-d');
    }

    public static function DashKeSlash($tanggal)
    {
        $date = DateTime::createFromFormat('Y-m-d H:i:s', $tanggal);
        return $date->format('d/m/Y H:i');
    }

    public static function DashKeSlashTanpaWaktu($tanggal)
    {
        $date = DateTime::createFromFormat('Y-m-d', $tanggal);
        return $date->format('d/m/Y');
    }
}
