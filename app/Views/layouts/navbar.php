<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="<?= base_url('/') ?>">
            CMS CI4
        </a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">

                    <a class="nav-link" href="<?= base_url('/') ?>">

                        Dashboard

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="<?= base_url('products') ?>">

                        Products

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="<?= base_url('users') ?>">

                        Users

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link" href="<?= base_url('transactions') ?>">

                        Transactions

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>