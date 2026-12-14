<!-- Modal-->
<div class="modal fade" id="mCRUDValidateCertificate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Aprobar Certificados</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-validateCertificate" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="col-md-3" hidden>
                            <div class="form-group ">
                                <input type="hidden" name="gform_training_request_id" id="gform_training_request" class="form-control" value="">
                                <input type="hidden" name="attendancesapproved[]" id="attendancesapproved" class="form-control" value="">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <div id="resultado">

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-light-success font-weight-bold" id="btnValidateCertificate">Guardar</button>
            </div>
        </div>
    </div>
</div>