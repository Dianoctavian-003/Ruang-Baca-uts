<?php
declare(strict_types=1);

require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/helpers.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

use EbookLibrary\Repositories\EbookRepository;
use EbookLibrary\Repositories\TransactionRepository;
use EbookLibrary\Repositories\UserRepository;
use EbookLibrary\Services\AuthService;
use EbookLibrary\Services\LoanService;

$dataDirectory = dirname(__DIR__) . '/data';
$ebooks = new EbookRepository($dataDirectory . '/ebooks.json');
$users = new UserRepository($dataDirectory . '/users.json');
$transactions = new TransactionRepository($dataDirectory . '/transactions.json');
$authService = new AuthService($users);
$loanService = new LoanService($ebooks, $transactions);
