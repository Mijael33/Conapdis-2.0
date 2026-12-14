<form id="formCRUDPsicology" method="POST">
    @csrf
    <div class="form-row">
        <div class="col-md-3" hidden>
            <div class="form-group ">
                <label for="">Id</label>
                <input type="hidden" name="id" id="id" placeholder="Id" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->id : '' }}">
                <input type="hidden" name="tab" id="tab1" placeholder="Id" class="form-control" value="tab2">
                <input type="hidden" name="gf_action_plan_id" class="form-control gf_action_plan_id" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->gf_action_plan_id : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Fecha</label>
                <input type="date" name="evaluation_date" id="evaluation_date" placeholder="Fecha de Evaluación" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->evaluation_date : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Cédula</label>
                <input type="number" name="ci_number" id="ci_number" placeholder="Cédula" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->ci_number : '' }}" min="0">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Referido por</label>
                <input type="text" name="performed_by" id="performed_by" placeholder="Referido por" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->performed_by : '' }}">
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
                    <input type="checkbox" name="is_pregnant" id="is_pregnant" onchange="handleSwitchClass(this,'preg')" {{ isset($actionplan->psicological) && isset($actionplan->psicological->is_pregnant) ? ($actionplan->psicological->is_pregnant ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-4 preg" style="display: none;">
            <div class="form-group">
                <label for="">Semanas de Gestación</label>
                <input type="number" name="gestation_weeks" id="gestation_weeks" placeholder="Cédula" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->gestation_weeks : '' }}" min="0">
            </div>
        </div>
        <div class="col-md-4 preg" style="display: none;">
            <div class="form-group">
                <label for="">N° de Partos</label>
                <input type="number" name="number_of_births" id="number_of_births" placeholder="Cédula" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->number_of_births : '' }}" min="0">
            </div>
        </div>
        <div class="col-md-4">
            <label>¿ Presenta Discapacidad ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="has_disability" id="has_disability" {{ isset($actionplan->psicological) && isset($actionplan->psicological->has_disability) ? ($actionplan->psicological->has_disability ? 'checked' : '') : '' }}/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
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
                <input type="text" name="physical_health" id="physical_health" placeholder="Enfermedades y/o Salud Física" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->physical_health : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Desarrollo Psicomotor</label>
                <input type="text" name="psychomotor_development" id="psychomotor_development" placeholder="Desarrollo Psicomotor" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->psychomotor_development : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <label>¿ Controla Esfinteres ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="sphincter_control" id="sphincter_control" {{ isset($actionplan->psicological) && isset($actionplan->psicological->sphincter_control) ? ($actionplan->psicological->sphincter_control ? 'checked' : '') : '' }}/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Conducta de Autocuidado</label>
                <input type="text" name="self_care_behavior" id="self_care_behavior" placeholder="Conducta de Autocuidado" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->self_care_behavior : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Sueño</label>
                <input type="text" name="sleep" id="sleep" placeholder="Sueño" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->sleep : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Alimentación</label>
                <input type="text" name="nutrition" id="nutrition" placeholder="Alimentación" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->nutrition : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Sexual</label>
                <input type="text" name="sexual_area" id="sexual_area" placeholder="Área Sexual" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->sexual_area : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Familiar</label>
                <input type="text" name="family_area" id="family_area" placeholder="Área Familiar" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->family_area : ''  }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Escolar</label>
                <input type="text" name="school_area" id="school_area" placeholder="Área Escolar" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->school_area : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Recreativa</label>
                <input type="text" name="recreational_area" id="recreational_area" placeholder="Área Recreativa" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->recreational_area : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Área Social</label>
                <input type="text" name="social_area" id="social_area" placeholder="Área Social" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->social_area : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Conducta Emocional</label>
                <input type="text" name="emotional_behavior" id="emotional_behavior" placeholder="Conducta Emocional" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->emotional_behavior : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Habilidades y Destrezas</label>
                <input type="text" name="skills_and_abilities" id="skills_and_abilities" placeholder="Habilidades y Destrezas" class="form-control" value="{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->skills_and_abilities : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Observaciones y Recomendaciones</label>
                <textarea type="text" name="observations_and_recommendations" id="observations_and_recommendations" placeholder="Observaciones y Recomendaciones" class="form-control">{{ ($actionplan && $actionplan->psicological) ? $actionplan->psicological->observations_and_recommendations : '' }}</textarea>
            </div>
        </div>

    </div>
    <div class="col-12 d-flex justify-content-end mt-5">
        <button type="button" class="btn btn-light-success font-weight-bold mr-1 mb-1 btnSaveAttentions">Guardar</button>
    </div>
</form>