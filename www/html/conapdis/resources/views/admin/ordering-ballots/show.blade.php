@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.orderingBallot.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.ordering-ballots.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.orderingBallot.fields.id') }}
                        </th>
                        <td>
                            {{ $orderingBallot->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.orderingBallot.fields.num_boleta') }}
                        </th>
                        <td>
                            {{ $orderingBallot->num_boleta }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.orderingBallot.fields.hour') }}
                        </th>
                        <td>
                            {{ $orderingBallot->hour }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.orderingBallot.fields.date') }}
                        </th>
                        <td>
                            {{ $orderingBallot->date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.orderingBallot.fields.expedient') }}
                        </th>
                        <td>
                            {{ $orderingBallot->expedient->num_expedient ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.orderingBallot.fields.guide') }}
                        </th>
                        <td>
                            {{ $orderingBallot->guide->num_guia ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.ordering-ballots.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection