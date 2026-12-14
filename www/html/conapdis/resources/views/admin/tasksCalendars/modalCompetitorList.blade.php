
<div class="row">
    <div class="col-12">
        <div class="modal" id="mCRUDLISTPARTICIPANTE">
            <div class="modal-dialog modal-lg"  id="tamañomodal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ trans('cruds.task.list_competitor') }}</h4>
                        <button type="button" class="btn btn-primary new" id="openModalRegister">Nuevo</button>
                        <button type="button" data-dismiss="modal"  class="close ">&times;</button>               
                    </div>
                    <div class="modal-body">
                        <div class="portlet-body">
                            <table class="table table-striped table-bordered table-hover order-column" id="dtTable" width="100%">
                                <thead></thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
#tamañomodal{
  width: 80% !important;

}
.new{
    margin-left:10px;
}
</style>
