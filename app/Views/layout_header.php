<?php require_once __DIR__ . '/../../config/helpers.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>SmartWaste Monitor</title><link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>"></head><body>
<div class="navbar"><div class="brand">♻ SmartWaste Monitor</div><div class="nav"><?php if(isset($_SESSION['user_id'])): ?><a href="<?= base_url('dashboard.php') ?>">Dashboard</a><a href="<?= base_url('monitoring.php') ?>">Monitoring</a><a href="<?= base_url('logout.php') ?>">Logout</a><?php else: ?><a href="<?= base_url('login.php') ?>">Login</a><a href="<?= base_url('register.php') ?>">Register</a><?php endif; ?></div></div>
<div class="container">
