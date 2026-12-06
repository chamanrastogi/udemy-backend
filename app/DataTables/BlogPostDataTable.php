<?php

namespace App\DataTables;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BlogPostDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowClass(fn ($row) => Str::snake(class_basename($row)).'-'.$row->id)
            ->addColumn('checkbox', function ($row) {
                return '<span class="form-check form-check-primary">
                            <input class="form-check-input mixed_child" value="'.$row->id.'" type="checkbox">
                        </span>';
            })
            ->editColumn('image', function (BlogPost $row) {
                if (empty($row->image)) {
                    return '<span class="badge bg-light text-muted">No image</span>';
                }

                return '<img src="'.e($row->image_url).'" alt="'.e($row->post_title).'"
                            class="rounded border" style="height:45px;width:80px;object-fit:cover;">';
            })
            ->editColumn('post_title', fn (BlogPost $row) => Str::limit($row->post_title ?? '', 40))
            ->addColumn('blog_category', fn (BlogPost $row) => $row->blogCategory?->blog_category ?? '-')
            ->addColumn('post_slug', fn (BlogPost $row) => $row->post_slug ?? '-')
            ->addColumn('action', function ($row) {
                $name = Str::snake(class_basename($row));
                $show = route('blog-posts.show', $row->id);
                $edit = route('blog-posts.edit', $row->id);

                return '<a href="'.$show.'" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="View">
                            <i data-feather="eye"></i>
                        </a>
                        <a href="'.$edit.'" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" title="Edit">
                            <i data-feather="edit"></i>
                        </a>
                        <a href="javascript:void(0)" onClick="deleteFunction('.$row->id.', \''.$name.'\')"
                           class="action-btn btn-edit bs-tooltip delete'.$row->id.'" data-toggle="tooltip" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>';
            })
            ->rawColumns(['checkbox', 'image', 'action'])
            ->setRowId('id');
    }

    public function query(BlogPost $model): QueryBuilder
    {
        return $model->newQuery()->with('blogCategory');
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('blog_post-table')
            ->setTableAttributes([
                'class' => 'table table-bordered table-hover align-middle w-100',
            ])
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1, 'desc')
            ->parameters([
                'processing' => true,
                'serverSide' => true,
                'drawCallback' => 'function() {
                    feather.replace();
                    $("#select-all").on("click", function() {
                        $(".mixed_child").prop("checked", this.checked);
                    });
                }',
                'oLanguage' => [
                    'oPaginate' => [
                        'sPrevious' => '<i data-feather="arrow-left"></i>',
                        'sNext' => '<i data-feather="arrow-right"></i>',
                    ],
                    'sSearch' => '<i data-feather="search"></i>',
                    'sSearchPlaceholder' => 'Search...',
                    'sLengthMenu' => 'Results : _MENU_',
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('checkbox')
                ->title('<input type="checkbox" id="select-all" class="form-check-input">')
                ->exportable(false)
                ->printable(false)
                ->width(10)
                ->addClass('text-center'),
            Column::make('id')->title('Id')->width(50),
            Column::make('image')->title('Image')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center'),
            Column::make('post_title')->title('Title'),
            Column::computed('blog_category')->title('Category')
                ->orderable(false)
                ->searchable(false),
            Column::make('post_slug')->title('Slug'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }
}
