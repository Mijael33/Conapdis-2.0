<div class="col-md-12 d-flex flex-col-reverse justify-content-center">
    <div class="row" style="margin:18px; text-align:center">
        <span class="btn btn-warning btn-shadow btn-xs mr-3 mb-3"><strong>Cédula :</strong> {{ $gfampcdadvices->identity_card ?? '' }}</span>
        <span class="btn btn-warning btn-shadow btn-xs mr-3 mb-3"><strong>Nombres de la PCD :</strong> {{ $gfampcdadvices->first_name ?? '-' }} {{ $gfampcdadvices->last_name ?? '' }}</span>
        <span class="btn btn-warning btn-shadow btn-xs mr-3 mb-3"><strong>Fecha Nac. :</strong> {{ $gfampcdadvices->birthdate ? \Carbon\Carbon::parse($gfampcdadvices->birthdate)->format('d-m-Y') : '' }}</span>
        <span class="btn btn-warning btn-shadow btn-xs mr-3 mb-3"><strong>Sexo :</strong> {{ $gfampcdadvices->sexo->nombre ?? '' }}</span>
        <span class="btn btn-warning btn-shadow btn-xs"><strong>Grado Discapacidad :</strong> {{ $gfampcdadvices->gradodiscapacidad->nombre ?? '' }}</span>
    </div>

</div>