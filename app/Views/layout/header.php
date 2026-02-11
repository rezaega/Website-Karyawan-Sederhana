<!DOCTYPE html>
<html>
<head>
    <title>Sistem Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <div class="container-fluid d-flex justify-content-between">
        <span class="navbar-brand "><a href="/karyawan/index" class="text-decoration-none text-white fw-bolder">
            Sistem Karyawan</a></span>
        <div class="ms-auto dropdown">
            <button 
                class="btn btn-light dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                <?= session()->get('username') ?>
            </button>
        <ul class="dropdown-menu ">
            <li>
                <a class="dropdown-item text-danger" href="/logout">
                    Logout
                </a>
            </li>
        </ul>
    </div>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<div class="d-flex">
