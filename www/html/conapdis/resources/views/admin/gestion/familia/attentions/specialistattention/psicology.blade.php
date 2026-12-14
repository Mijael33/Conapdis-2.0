 <div class="col-md-4">
            <div class="form-group">
                <p style="display: inline-block;">
                    Fecha : {{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->evaluation_date : '' }}
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Cédula</label>
                <textarea type="number" name="ci_number" id="ci_number" placeholder="Cédula" class="form-control" value="" min="0">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->ci_number : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Referido por</label>
                <textarea type="text" name="performed_by" id="performed_by" placeholder="Referido por" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->performed_by : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Descripción de la Situación</label>
                <textarea name="situation_description" id="situation_description" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->situation_description : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <label>¿ Esta Embarazada ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                <input type="checkbox" name="is_pregnant" id="is_pregnant" {{ $actionplan && $actionplan->psicological ? ($actionplan->psicological->is_pregnant == 0 ? 'checked' : '') : '' }}/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
                    <input style="margin-top:10px" type="checkbox" name="is_pregnant" id="is_pregnant"  {{ $actionplan && $actionplan->psicological ? ($actionplan->psicological->is_pregnant == 1 ? 'checked' : '') : '' }} />
                    <span></span>
            </span>
        </div>
        <div class="col-md-4 preg" style="display: none;">
            <div class="form-group">
                <label for="">Semanas de Gestación</label>
                <textarea type="number" name="gestation_weeks" id="gestation_weeks" placeholder="Cédula" class="form-control" value="" min="0">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->gestation_weeks : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4 preg" style="display: none;">
            <div class="form-group">
                <label for="">N° de Partos</label>
                <textarea type="number" name="number_of_births" id="number_of_births" placeholder="Cédula" class="form-control" value="" min="0">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->number_of_births : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <label>¿ Presenta Discapacidad ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="has_disability" id="has_disability"  {{ $actionplan && $actionplan->psicological ? ($actionplan->psicological->has_disability == 0 ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
                    <input type="checkbox" name="has_disability" id="has_disability" {{ $actionplan && $actionplan->psicological ? ($actionplan->psicological->has_disability == 1 ? 'checked' : '') : '' }}/>
                    <span></span>   
            </span>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Antecedentes de la Conducta</label>
                <textarea name="behavioral_history" id="behavioral_history" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->behavioral_history : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Enfermedades y/o Salud Física</label>
                <textarea type="text" name="physical_health" id="physical_health" placeholder="Enfermedades y/o Salud Física" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->physical_health : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Desarrollo Psicomotor</label>
                <textarea type="text" name="psychomotor_development" id="psychomotor_development" placeholder="Desarrollo Psicomotor" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->psychomotor_development : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <label>¿ Controla Esfinteres ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                   <input type="checkbox" name="sphincter_control" id="sphincter_control" {{ $actionplan && $actionplan->psicological ? ($actionplan->psicological->sphincter_control == 0 ? 'checked' : '') : '' }} >
                    <span></span>
                </label>
                <label class="col-3">Si</label>
                    <input type="checkbox" name="sphincter_control" id="sphincter_control" {{ $actionplan && $actionplan->psicological ? ($actionplan->psicological->sphincter_control == 1 ? 'checked' : '') : '' }}>
                    <span></span>
            </span>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Conducta de Autocuidado</label>
                <textarea type="text" name="self_care_behavior" id="self_care_behavior" placeholder="Conducta de Autocuidado" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->self_care_behavior : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Sueño</label>
                <textarea type="text" name="sleep" id="sleep" placeholder="Sueño" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->sleep : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Alimentación</label>
                <textarea type="text" name="nutrition" id="nutrition" placeholder="Alimentación" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->nutrition : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Sexual</label>
                <textarea type="text" name="sexual_area" id="sexual_area" placeholder="Área Sexual" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->sexual_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Familiar</label>
                <textarea type="text" name="family_area" id="family_area" placeholder="Área Familiar" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->family_area : ''  }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Escolar</label>
                <textarea type="text" name="school_area" id="school_area" placeholder="Área Escolar" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->school_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Recreativa</label>
                <textarea type="text" name="recreational_area" id="recreational_area" placeholder="Área Recreativa" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->recreational_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Social</label>
                <textarea type="text" name="social_area" id="social_area" placeholder="Área Social" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->social_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Conducta Emocional</label>
                <textarea type="text" name="emotional_behavior" id="emotional_behavior" placeholder="Conducta Emocional" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->emotional_behavior : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Habilidades y Destrezas</label>
                <textarea type="text" name="skills_and_abilities" id="skills_and_abilities" placeholder="Habilidades y Destrezas" class="form-control" value="">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->skills_and_abilities : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Observaciones y Recomendaciones</label>
                <textarea type="text" name="observations_and_recommendations" id="observations_and_recommendations" placeholder="Observaciones y Recomendaciones" class="form-control">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->observations_and_recommendations : '' }}</textarea>
            </div>
        </div>