<?php

namespace Pbo\marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\Payment;

class Jasa {

    use Produk;
    
    public function payment(Payment $payment) {
        
        return $payment->pay();
    }
}