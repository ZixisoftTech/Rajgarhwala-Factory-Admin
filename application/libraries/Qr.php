<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qr
{
    public function generate($data, $file)
    {
        require_once APPPATH . 'libraries/phpqrcode/qrlib.php';

        QRcode::png($data, $file, QR_ECLEVEL_L, 10);
    }
}
