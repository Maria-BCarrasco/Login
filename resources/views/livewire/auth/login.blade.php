<div>
    <div class="container" style="width: 500px;">
        <div class="card center" style="border-radius: 20px; padding: 20px; margin-top: 90px;">
            <div class="card-body" style="background-color: #ffffff;">
                <h4 class="card-title bi bi-shield">&nbsp;Acessar Sistema</h4>
                <p class="card-text">Entre com suas credenciais para continuar</p>
                <h3 style="font-family:monospace; color: rgb(149, 150, 150); "></h3><br>
                <div class="cb border border-primary"
                    style=" background-color: #bac1ff; border-radius: 10px; padding: auto; justify-content:left;">
                    <p style="color: rgb(0, 0, 177); margin-left: 10px; padding:5px; font-size:14px; margin: 8px">
                        <b>Hospital Central</b> <br>
                        São Paulo - SP</p>
                </div> <br>
                    @if (session()->has('error'))
                    <div class="alert alert-danger">{{session('error')}}</div>
                    @endif

                <form wire:submit.prevent='login'>
                <label for="name" class="form-label"><b>E-mail Corporativo</b></label>
                <input
                    style="width: 100%; padding: 12px 20px; margin: 8px 0; display: inline-block; border: 1px solid #ccc; box-sizing: border-box;"
                    type="text" id="email" wire:model='email'  class="form-control" placeholder="seu.email@medstock.com">

                <label for="password" class="form-label"><b>Senha</b></label>
                <input
                    style="width: 100%; padding: 12px 20px; margin: 8px 0; display: inline-block; border: 1px solid #ccc; box-sizing: border-box;"
                    type="password" id="password" wire:model='password' class="form-control" placeholder=".......">
                <label> <br>
                    <input type="checkbox" checked="checked" name="remember"> Lembrar-me </label>
                <span class="psw" style="text-align: left; margin-left: 160px;"> <a
                        href="file:///C:/Users/Aluno/Desktop/login/senha.html">Esqueceu a senha?</a></span>



                <button type="submit" class="btn btn-lg"
                    style="background-color: #0600b0; color: white; width: 100%; font-size:medium; margin-top: 15px;">Entrar
                    no Sistema </button>
                </form>    



            </div>

        </div>
    </div>

</div>
