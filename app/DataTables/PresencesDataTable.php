<?php

namespace App\DataTables;

use App\Models\Presence;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class PresencesDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Presence> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
{
    return (new EloquentDataTable($query))
        ->addColumn('action', function($row) {
            return '
            <div class="d-flex gap-1 justify-content-center">
                <a href="'.route('presence.show', $row->id).'" class="btn btn-sm btn-secondary">
                    Detail
                </a>
                
                <a href="'.route('presence.edit', $row->id).'" class="btn btn-sm btn-warning">
                    Edit
                </a>
                
                <form action="'.route('presence.destroy', $row->id).'" method="POST" class="m-0">
                    '.csrf_field().'
                    '.method_field('DELETE').'
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin menghapus data ini?\')">
                        Hapus
                    </button>
                </form>
            </div>';
        })
        ->rawColumns(['action'])
        ->setRowId('id');
}
    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Presence>
     */
    public function query(Presence $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('presences-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
            Button::make('csv'),
            Button::make('pdf'),
            Button::make('print'),
            Button::make('reset'),
            Button::make('reload')
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
{
    return [
        Column::make('id')
            ->title('')
            ->render('meta.row + meta.settings._iDisplayStart + 1;')
            ->width(50),
        Column::make('nama_kegiatan')
            ->title('Nama Kegiatan'),
        Column::make('tgl_kegiatan')
            ->title('Waktu Mulai'),
        Column::computed('action')
            ->exportable(false)
            ->printable(false)
            ->width(150)
            ->addClass('text-center'),
    ];
}

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Presences_' . date('YmdHis');
    }
}
