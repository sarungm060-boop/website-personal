<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    .sidebar {
        width: 280px;
        min-height: 100vh;
        background: linear-gradient(135deg, #064d45, #0b6b61);
        color: white;
        padding: 25px 20px;
        overflow-y: auto;
    }

    .logo-box {
        text-align: center;
        margin-bottom: 35px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, .15);
    }

    .logo-box h2 {
        font-size: 24px;
        margin-bottom: 5px;
    }

    .logo-box p {
        font-size: 13px;
        opacity: .8;
    }

    .menu {
        list-style: none;
    }

    .menu li {
        margin-bottom: 8px;
    }

    .menu a,
    .dropdown-btn {
        width: 100%;
        border: none;
        background: none;

        color: white;
        text-decoration: none;

        display: flex;
        align-items: center;
        justify-content: space-between;

        padding: 13px 15px;

        border-radius: 12px;

        cursor: pointer;

        font-size: 15px;

        transition: .3s;
    }

    .menu a:hover,
    .dropdown-btn:hover {
        background: rgba(255, 255, 255, .1);
    }

    .menu-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .submenu {
        display: none;
        margin-left: 15px;
        margin-top: 5px;
    }

    .submenu a {
        font-size: 14px;
        padding: 10px 15px;
    }

    .submenu.show {
        display: block;
    }

    .logout {
        margin-top: 25px;
    }
</style>

<div class="sidebar">

    <div class="logo-box">
        <h2>Admin Panel</h2>
        <p>SD Negeri Kedungrejo</p>
    </div>

    <ul class="menu">

        <!-- Dashboard -->
        <li>
            <a href="/sekolahku/admin/index.php">
                <span class="menu-left">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </span>
            </a>
        </li>

        <!-- HOME WEBSITE -->
        <li>

            <button class="dropdown-btn">

                <span class="menu-left">
                    <i class="fa-solid fa-globe"></i>
                    Home Website
                </span>

                <i class="fa-solid fa-chevron-down"></i>

            </button>

            <div class="submenu">

                <a href="/sekolahku/admin/home/hero.php">
                    Hero
                </a>

                <a href="/sekolahku/admin/home/stats.php">
                    Statistik
                </a>

                <a href="/sekolahku/admin/home/sambutan.php">
                    Sambutan
                </a>

                <a href="/sekolahku/admin/home/visi.php">
                    Visi & Misi
                </a>

                <a href="/sekolahku/admin/home/kontak.php">
                    Kontak
                </a>

            </div>

        </li>

        <!-- PROFIL -->
        <li>

            <button class="dropdown-btn">

                <span class="menu-left">
                    <i class="fa-solid fa-school"></i>
                    Profil
                </span>

                <i class="fa-solid fa-chevron-down"></i>

            </button>

            <div class="submenu">

                <a href="/sekolahku/admin/profil/identitas.php">
                    Identitas Sekolah
                </a>

                <a href="/sekolahku/admin/profil/sejarah.php">
                    Sejarah Sekolah
                </a>

            </div>

        </li>

        <!-- AKADEMIK -->
        <li>

            <button class="dropdown-btn">

                <span class="menu-left">
                    <i class="fa-solid fa-graduation-cap"></i>
                    Akademik
                </span>

                <i class="fa-solid fa-chevron-down"></i>

            </button>

            <div class="submenu">

                <a href="/sekolahku/admin/program-unggulan.php">
                    Program Unggulan
                </a>

                <a href="/sekolahku/admin/akademik/fasilitas.php">
                    Fasilitas
                </a>

                <a href="/sekolahku/admin/akademik/ekstrakurikuler.php">
                    Ekstrakurikuler
                </a>

            </div>

        </li>

        <!-- PPDB -->
        <li>

            <button class="dropdown-btn">

                <span class="menu-left">
                    <i class="fa-solid fa-user-plus"></i>
                    PPDB
                </span>

                <i class="fa-solid fa-chevron-down"></i>

            </button>

            <div class="submenu">

                <a href="#">
                    Informasi PPDB
                </a>

                <a href="#">
                    Jadwal PPDB
                </a>

            </div>

        </li>

        <!-- BERITA -->
        <li>

            <a href="#">
                <span class="menu-left">
                    <i class="fa-solid fa-newspaper"></i>
                    Berita
                </span>
            </a>

        </li>

        <!-- LOGOUT -->
        <li class="logout">

            <a href="/sekolahku/auth/logout.php">

                <span class="menu-left">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </span>

            </a>

        </li>

    </ul>

</div>

<script>

    const dropdowns =
        document.querySelectorAll('.dropdown-btn');

    dropdowns.forEach(btn => {

        btn.addEventListener('click', () => {

            btn.nextElementSibling
                .classList.toggle('show');

        });

    });

</script>