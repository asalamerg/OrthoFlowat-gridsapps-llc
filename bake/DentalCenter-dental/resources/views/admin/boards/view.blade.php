@extends('layoutes.admin.mastar')
@section('title', 'View board')
@section('bredcrumb')
    <div class="partner-title">
        <div class="row">
            <div class="col-6">
                <h3>{{ trans('boards.plural') }}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a
                            href="{{ route('boards.index', ['project_id' => request('project_id')]) }}">{{ trans('boards.plural') }}</a>
                    </li>
                    <li class="breadcrumb-item">{{ trans('boards.view_board') }}</li>
                </ol>
            </div>
        </div>
    </div>

@stop
@section('content')
    <div class="content-body">
        <div class="container-fluid">

            <h2>{{ $board->name }}</h2>
            <!-- زر إضافة Board -->
            <button id="addBoardBtn" class="btn btn-success mb-3">+ إضافة بورد</button>
            <div id="myKanban"></div>
        </div>
    </div>


@stop
@push('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jkanban@1.3.1/dist/jkanban.min.css" />
    <style>
        /*  #myKanban {
                                                                                                                overflow-x: scroll;
                                                                                                                padding: 10px;

                                                                                                            }

                                                                                                            .item_handle {
                                                                                                                cursor: grab;
                                                                                                                font-weight: bold;
                                                                                                                padding-right: 5px;
                                                                                                            }

                                                                                                            .kanban-item {
                                                                                                                display: flex;
                                                                                                                align-items: center;
                                                                                                                justify-content: start;
                                                                                                            }

                                                                                                            .kanban-title-board {
                                                                                                                cursor: pointer;
                                                                                                            } */

        #myKanban {
            overflow-x: auto;
            padding: 10px;
        }

        .kanban-title-board {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .board-delete-btn {
            background: transparent;
            border: none;
            color: red;
            font-weight: bold;
            cursor: pointer;
        }

        .task-delete-btn {
            margin-left: auto;
            background: transparent;
            border: none;
            color: red;
            cursor: pointer;
        }

        .kanban-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
    </style>
@endpush

@push('vendor-scripts')
    <!-- إضافة مكتبة SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/jkanban@1.3.1/dist/jkanban.min.js"></script>

    <script>
        function withDeleteButton(title, isBoard = false) {
            if (isBoard) {
                return `<span class="board-title-text">${title}</span>
                        <button class="board-delete-btn" title="حذف البورد">×</button>`;
            }
            return `<span class="task-title-text">${title}</span>
                    <button class="task-delete-btn" title="حذف المهمة">🗑️</button>`;
        }
        // دالة إدخال نص أنيقة
        function askForName(title, placeholder, callback) {
            Swal.fire({
                title: title,
                input: 'text',
                inputPlaceholder: placeholder,
                showCancelButton: true,
                confirmButtonText: 'حفظ',
                cancelButtonText: 'إلغاء',
                inputValidator: (value) => {
                    if (!value) {
                        return 'الرجاء إدخال اسم صحيح';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    callback(result.value);
                }
            });
        }

        // دالة تأكيد الحذف
        function confirmDelete(message, callback) {
            Swal.fire({
                title: 'تأكيد الحذف',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'حذف',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    callback();
                    Swal.fire('تم الحذف!', '', 'success');
                }
            });
        }

        var boardData = @json($boardData);
        boardData = boardData.map(board => {
            board.title = withDeleteButton(board.title, true);
            board.item = board.item.map(task => {
                task.title = withDeleteButton(task.title, false);
                return task;
            });
            return board;
        });


        var KanbanBoard = new jKanban({
            element: '#myKanban',
            gutter: '15px',
            widthBoard: '300px',
            dragBoards: true,
            itemAddOptions: {
                enabled: true,
                content: '+',
                class: 'kanban-title-button btn btn-sm btn-primary',
                footer: false
            },

            // ✅ تفعيل السحب باستخدام مقبض مخصص
            itemHandleOptions: {
                enabled: false,
                handleClass: "item_handle",
                customCssHandler: "drag_handler",
                customCssIconHandler: "drag_handler_icon",
                customHandler: "<span class='item_handle me-2'>↕</span> %title%"
            },

            // ✅ أحداث
            click: function(el) {
                console.log("clicked", el);

            },
            context: function(el, event) {
                if (confirm("هل تريد حذف هذه البطاقة؟")) {
                    el.parentNode.removeChild(el);
                }
            },

            dragEl: function(el, source) {
                console.log("جارٍ سحب العنصر:", el);
            },
            dragendEl: function(el) {
                console.log("تم الانتهاء من السحب:", el);
            },
            dropEl: function(el, target, source, sibling) {
                console.log("تم إفلات العنصر", el, "في", target);
            },
            dragBoard: function(el, source) {
                console.log("جارٍ سحب البورد:", el);
            },
            dragendBoard: function(el) {
                console.log("تم إفلات البورد:", el);
            },


            boards: boardData
        });




        //////
        /** ✅ إضافة Board جديدة */
        document.getElementById('addBoardBtn').addEventListener('click', function() {
            askForName('إضافة بورد', 'اكتب اسم البورد', function(name) {
                var boardId = "{{ $board->id }}"; // 🔹 جيب الـ ID للبورد الحالي
                var url =
                    "{{ route('api.columns.store', ['project' => $project->id, 'board' => ':boardId']) }}";
                url = url.replace(':boardId', boardId);
                fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            title: name, // ✅ تطابق مع الـ storeAPI
                            project_id: "{{ $project->id }}"
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        KanbanBoard.addBoards([{
                            id: '_' + data.id,
                            title: withDeleteButton(data.title,
                                true), // ✅ تطابق مع استجابة Laravel
                            class: 'bg-secondary',
                            item: []
                        }]);
                    });
            });
        });


        /** ✅ تعديل اسم Board */
        document.addEventListener('dblclick', function(e) {
            if (e.target.classList.contains('board-title-text')) {
                const colElement = e.target.closest('.kanban-board');
                const columnId = colElement.getAttribute('data-id').replace('_', '');
                const currentName = e.target.innerText;
                askForName('تعديل اسم البورد', 'اكتب اسم البورد الجديد', function(newName) {
                    var url =
                        "{{ route('api.columns.update', ['project' => $project->id, 'column' => ':id']) }}";
                    url = url.replace(':id', columnId);
                    fetch(url, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                title: newName,
                                project_id: "{{ $project->id }}"
                            })
                        })
                        .then(res => res.json())
                        .then(() => {
                            e.target.innerText = newName;
                        });
                });
            }
        });

        // حذف البورد
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('board-delete-btn')) {
                const colElement = e.target.closest('.kanban-board');
                const columnId = colElement.getAttribute('data-id').replace('_', '');
                const boardName = colElement.querySelector('.board-title-text').innerText;

                confirmDelete(`هل تريد حذف البورد "${boardName}"؟`, function() {
                    var url =
                        "{{ route('api.columns.destroy', ['project' => $project->id, 'column' => ':id']) }}";
                    url = url.replace(':id', columnId);
                    fetch(url + "?project_id={{ $project->id }}", {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    }).then(() => {
                        KanbanBoard.removeBoard('_' + columnId);
                    });
                });
            }
        });


        /** ✅ تعديل اسم Task */
        document.addEventListener('dblclick', function(e) {
            if (e.target.classList.contains('task-title-text')) {
                const cardElement = e.target.closest('.kanban-item');
                const cardId = cardElement.getAttribute('data-eid').replace('_', '');
                const currentText = e.target.innerText;

                askForName('تعديل اسم المهمة', 'اكتب اسم المهمة الجديدة', function(newText) {
                    var url =
                        "{{ route('api.cards.update', ['project' => $project->id, 'card' => ':id']) }}";
                    url = url.replace(':id', cardId);
                    fetch(url, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                title: newText
                            })
                        })
                        .then(res => res.json())
                        .then(() => {
                            e.target.innerText = newText;
                        });
                });
            }
        });


        /** ✅ حذف Task بزر الحذف */
        // حذف تاسك
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('task-delete-btn')) {
                const cardElement = e.target.closest('.kanban-item');
                const cardId = cardElement.getAttribute('data-eid').replace('_', '');
                const taskName = cardElement.querySelector('.task-title-text').innerText;

                confirmDelete(`هل تريد حذف المهمة "${taskName}"؟`, function() {
                    var url =
                        "{{ route('api.cards.destroy', ['project' => $project->id, 'card' => ':id']) }}";
                    url = url.replace(':id', cardId);
                    fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    }).then(() => {
                        cardElement.remove();
                    });
                });
            }
        });



        // إضافة تاسك
        document.addEventListener('click', function(e) {
            if (e.target.matches('.kanban-title-button')) {
                const boardId = e.target.closest('.kanban-board').getAttribute('data-id').replace('_', '');

                askForName('إضافة مهمة', 'اكتب اسم المهمة', function(taskName) {
                    var url =
                        "{{ route('api.cards.store', ['project' => $project->id, 'column' => ':columnId']) }}";
                    url = url.replace(':columnId', boardId);
                    fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                title: taskName
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            KanbanBoard.addElement('_' + boardId, {
                                id: '_' + data.id,
                                title: withDeleteButton(data.title)
                            });
                        });
                });
            }
        });
    </script>
@endpush
