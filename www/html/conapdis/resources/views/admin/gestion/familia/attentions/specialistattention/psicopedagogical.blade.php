<div class="col-md-3">
            <div class="form-group">
                <label for="">Fecha de Evaluación</label>
                <textarea type="date" name="evaluation_date" id="evaluation_date_psico" placeholder="Fecha de Evaluación" class="form-control" value="">{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->evaluation_date : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Grado de Instrucción</label>
                <textarea type="text" name="educational_level" id="educational_level_psico" placeholder="Grado de Instrucción" class="form-control" value="">{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->educational_level : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Oficio</label>
                <textarea type="text" name="occupation" id="occupation_psico" placeholder="Oficio" class="form-control" value="">{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->occupation : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-3">
            <label>¿ Estudia ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="is_studying" id="is_studying"  {{ isset($actionplan->psicopedagogical) && isset($actionplan->psicopedagogical->is_studying) ? ($actionplan->psicopedagogical->is_studying ? 'checked' : '') : '' }}/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-6 study" style="display: none;">
            <div class="form-group">
                <label for="">Nombre del Centro Educativo</label>
                <textarea type="text" name="educational_center" id="educational_center_psico" placeholder="Nombre del Centro Educativo" class="form-control" value="">{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->educational_center : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6 study" style="display: none;">
            <div class="form-group">
                <label for="">Ubicación</label>
                <textarea type="text" name="location" id="location_psico" placeholder="Ubicación" class="form-control" value="">{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->location : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área Psicomotora</label>
                <textarea name="psychomotor_area" id="psychomotor_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->psychomotor_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área Intelectual</label>
                <textarea name="intellectual_area" id="intellectual_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->intellectual_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área Académica</label>
                <textarea name="academic_area" id="academic_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->academic_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área de Lenguaje</label>
                <textarea name="language_area" id="language_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->language_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área Emocional-Social</label>
                <textarea name="emotional_social_area" id="emotional_social_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->emotional_social_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Lectura</label>
                <textarea name="reading" id="reading" rows="2" class="form-control" required value="">{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->reading : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Escritura</label>
                <textarea name="writing" id="writing" rows="2" class="form-control" required value="">{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->writing : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Cálculo</label>
                <textarea name="calculation" id="calculation" rows="2" class="form-control" required value="">{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->calculation : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Observaciones Generales</label>
                <textarea name="observations" id="observations_psico" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->observations : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Conclusiones y Recomendaciones</label>
                <textarea name="conclusions_and_recommendations" id="conclusions_and_recommendations_psico" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->conclusions_and_recommendations : '' }}</textarea>
            </div>
        </div>