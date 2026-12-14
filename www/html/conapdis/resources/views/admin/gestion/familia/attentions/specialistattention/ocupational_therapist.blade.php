 <div class="col-md-4">
            <div class="form-group">
                <p style="display: inline-block;">
                    Fecha de Evaluación : {{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->evaluation_date : '' }}
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Cédula:</label>
                <textarea type="number" name="ci_number" id="ci_number_therapist" placeholder="Cédula" class="form-control">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->ci_number : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Actividades Diarias</label>
                <textarea type="text" name="activities_of_daily_living" id="activities_of_daily_living" placeholder="Actividades Diarias" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->activities_of_daily_living : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Actividades Instrumentales Diarias</label>
                <textarea type="text" name="instrumental_activities_of_daily_living" id="instrumental_activities_of_daily_living" placeholder="Actividades Instrumentales Diarias" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->instrumental_activities_of_daily_living : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Descanso y Sueño</label>
                <textarea type="text" name="rest_and_sleep" id="rest_and_sleep" placeholder="Descanso y Sueño" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->rest_and_sleep : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Educación</label>
                <textarea type="text" name="education" id="education" placeholder="Educación" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->education : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Trabajo</label>
                <textarea type="text" name="work" id="work" placeholder="Trabajo" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->work : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Juego</label>
                <textarea type="text" name="play" id="play" placeholder="Juego" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->play : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Ocio</label>
                <textarea type="text" name="leisure" id="leisure" placeholder="Ocio" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->leisure : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Participación Social</label>
                <textarea type="text" name="social_participation" id="social_participation" placeholder="Participación Social" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->social_participation : '' }}</textarea>
            </div>
        </div>
  <div class="page_break"></div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="" style="text-decoration: underline;font-size:22px;font-weight:500">COMPONENTES DEL DESEMPEÑO</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Motor</label>
                <textarea type="text" name="motor_skills" id="motor_skills" placeholder="Motor" class="form-control" value="">{{ $actionplan->ocupacional->motor_skills  }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Sensorial Perceptivo</label>
                <textarea type="text" name="sensory_perceptual_skills" id="sensory_perceptual_skills" placeholder="Sensorial Perceptivo" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->sensory_perceptual_skills : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Regulación Emocional</label>
                <textarea type="text" name="emotional_regulation" id="emotional_regulation" placeholder="Regulación Emocional" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->emotional_regulation : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Cognitivo</label>
                <textarea type="text" name="cognitive_skills" id="cognitive_skills" placeholder="Cognitivo" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->cognitive_skills : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Comunicativo y Sociales</label>
                <textarea type="text" name="communicative_and_social_skills" id="communicative_and_social_skills" placeholder="Comunicativo y Sociales" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->communicative_and_social_skills : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Intereses</label>
                <textarea type="text" name="interests" id="interests" placeholder="Intereses" class="form-control" value="">{{ ($actionplan && $actionplan->ocupacional) ? $actionplan->ocupacional->interests : '' }}</textarea>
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