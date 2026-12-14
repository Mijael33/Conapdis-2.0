<form id="formCRUDtherapistOcupational" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <h2 style="text-decoration: underline;">ÁREA DE OCUPACIÓN</h2>
        </div>
    </div>
    <div class="form-row">
        <div class="col-md-3" hidden>
            <div class="form-group ">
                <label for="">Id</label>
                <input type="hidden" name="id" id="id" placeholder="Id" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->id : '' }}">
                <input type="hidden" name="tab" id="tab1" placeholder="Id" class="form-control" value="tab2">
                <input type="hidden" name="gf_action_plan_id" class="form-control gf_action_plan_id" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->gf_action_plan_id : '' }}">
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="">Fecha de Evaluación</label>
                <input type="date" name="evaluation_date" id="evaluation_date_therapist" placeholder="Fecha de Evaluación" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->evaluation_date : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Cédula:</label>
                <input type="number" name="ci_number" id="ci_number_therapist" placeholder="Cédula" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->ci_number : '' }}" min="0">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Actividades Diarias</label>
                <input type="text" name="activities_of_daily_living" id="activities_of_daily_living" placeholder="Actividades Diarias" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->activities_of_daily_living : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Actividades Instrumentales Diarias</label>
                <input type="text" name="instrumental_activities_of_daily_living" id="instrumental_activities_of_daily_living" placeholder="Actividades Instrumentales Diarias" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->instrumental_activities_of_daily_living : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Descanso y Sueño</label>
                <input type="text" name="rest_and_sleep" id="rest_and_sleep" placeholder="Descanso y Sueño" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->rest_and_sleep : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Educación</label>
                <input type="text" name="education" id="education" placeholder="Educación" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->education : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Trabajo</label>
                <input type="text" name="work" id="work" placeholder="Trabajo" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->work : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Juego</label>
                <input type="text" name="play" id="play" placeholder="Juego" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->play : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Ocio</label>
                <input type="text" name="leisure" id="leisure" placeholder="Ocio" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->leisure : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Participación Social</label>
                <input type="text" name="social_participation" id="social_participation" placeholder="Participación Social" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->social_participation : '' }}">
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="" style="text-decoration: underline;font-size:22px;font-weight:500">COMPONENTES DEL DESEMPEÑO</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Motor</label>
                <input type="text" name="motor_skills" id="motor_skills" placeholder="Motor" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->motor_skills : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Sensorial Perceptivo</label>
                <input type="text" name="sensory_perceptual_skills" id="sensory_perceptual_skills" placeholder="Sensorial Perceptivo" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->sensory_perceptual_skills : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Regulación Emocional</label>
                <input type="text" name="emotional_regulation" id="emotional_regulation" placeholder="Regulación Emocional" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->emotional_regulation : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Cognitivo</label>
                <input type="text" name="cognitive_skills" id="cognitive_skills" placeholder="Cognitivo" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->cognitive_skills : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Comunicativo y Sociales</label>
                <input type="text" name="communicative_and_social_skills" id="communicative_and_social_skills" placeholder="Comunicativo y Sociales" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->communicative_and_social_skills : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Intereses</label>
                <input type="text" name="interests" id="interests" placeholder="Intereses" class="form-control" value="{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->interests : '' }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Observaciones Generales</label>
                <textarea name="general_observations" id="general_observations" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->general_observations : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Conclusiones y Recomendaciones</label>
                <textarea name="conclusions_and_recommendations" id="conclusions_and_recommendations" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->conclusions_and_recommendations : '' }}</textarea>
            </div>
        </div>
    </div>
    <div class="col-12 d-flex justify-content-end mt-5">
        <button type="button" class="btn btn-light-success font-weight-bold mr-1 mb-1 btnSaveAttentions">Guardar</button>
    </div>
</form>