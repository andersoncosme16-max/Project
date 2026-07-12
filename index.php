<?php include('layouts/header.php'); ?>

<!-- O container principal já está centralizado pelo CSS do body -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-sm-10">
            
            <!-- Este card herdará automaticamente o efeito de vidro do style.css -->
            <div class="card p-5 shadow-lg">
                <div class="text-center mb-4">
                    <h1 class="fw-bold text-white">Descubra seu Signo</h1>
                    <p class="text-white-50">Consulte o que os astros dizem sobre o seu nascimento.</p>
                    <hr class="border-light opacity-25">
                </div>
                
                <form id="signo-form" method="POST" action="show_zodiac_sign.php">
                    <div class="mb-4">
                        <label for="data_nascimento" class="form-label text-white">Sua Data de Nascimento</label>
                        <!-- O input também precisa de um toque de transparência -->
                        <input type="date" class="form-control text-center" id="data_nascimento" name="data_nascimento" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Consultar Astros</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>
