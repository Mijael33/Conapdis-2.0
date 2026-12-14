<form id="atencionPreferencial" action="#" role="form" style="display: contents;">
    <div class="form-group hide">
        <input type="hidden" id="attention_preferencial_id" name="id">
        <input type="hidden" class="form-control type-form"  name="user_id" value="{{ \Auth::user()->id }}">
        <input type="hidden" class="form-control type-form guide_inspection_id"  name="guide_inspection_id" >
    </div>
    @csrf

    <div class="form-group col-lg-12">
        <h3><b>8.   ATENCION PREFERENCIAL</b></h3>
    </div>

    <legend style="font-style: oblique;" class="text-center">Ley para las Personas con Discapacidad - G.O. N° 38.598 - 05/01/2007 Artículos: 35.</legend>
    <div class="form-group col-lg-12">
       
    </div>

    
        <div class="form-group col-lg-3">
            <div class="form-check">
                <label class="form-check-label" for="pleno_acceso">Pleno Acceso</label><br>
                <input class="form-check-input clear" type="checkbox" name="pleno_acceso" id="pleno_acceso" value="1" disabled
                    {{ (isset($guidePreferencialAtention->pleno_acceso) && $guidePreferencialAtention->pleno_acceso == 1) ? 'checked' : '' }}/>
                
            </div>
        </div>

        <div class="form-group col-lg-3">
            <div class="form-check">
                <label class="form-check-label" for="buen_trato">Buen Trato</label><br>
                <input class="form-check-input clear" type="checkbox" name="buen_trato" id="buen_trato" value="1" disabled
                    {{ (isset($guidePreferencialAtention->buen_trato) && $guidePreferencialAtention->buen_trato == 1) ? 'checked' : '' }}/>
                
            </div>
        </div>

        <div class="form-group col-lg-3">
            <div class="form-check">
                <label class="form-check-label" for="debida_informacion">Debida Información</label><br>
                <input class="form-check-input clear" type="checkbox" name="debida_informacion" id="debida_informacion" value="1" disabled
                    {{ (isset($guidePreferencialAtention->debida_informacion) && $guidePreferencialAtention->debida_informacion == 1) ? 'checked' : '' }}/>
                
            </div>
        </div>

        <div class="form-group col-lg-3">
            <div class="form-check">
            <label class="form-check-label" for="agilidad_en_los_tramites">Agilidad en los Tramites</label><br>
                <input class="form-check-input clear" type="checkbox" name="agilidad_en_los_tramites" id="agilidad_en_los_tramites" value="1" disabled
                    {{ (isset($guidePreferencialAtention->agilidad_en_los_tramites) && $guidePreferencialAtention->agilidad_en_los_tramites == 1) ? 'checked' : '' }}/>
                
            </div>
        </div>
    
    
    
</form>