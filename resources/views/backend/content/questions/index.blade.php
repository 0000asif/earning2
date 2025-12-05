@extends('backend.master')

@section('title', env('APP_NAME') . ' - FAQ')

@section('maincontent')


    <div class="container-fluid pt-4 px-4">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-xl-12">
                <div class="h-100 bg-secondary rounded p-4 pb-0">
                    <div class="d-flex align-items-center justify-content-between" style="width: 50%;float:left;">
                        <h6 class="mb-0">FAQ List</h6>
                    </div>
                    <div class="" style="width: 50%;float:left;">
                        <a href="{{ route('admin.faq.create') }}" class="btn btn-primary" style="float: right">+ Add
                            FAQ</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-12 col-xl-12">
                <div class="bg-secondary rounded h-100 p-4">
                    <div class="data-tables">
                        <table class="table table-dark" id="faqTable" width="100%" style="text-align: center;">
                            <thead class="thead-light">

                                <tr>
                                    <th>SL</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($questions as $key => $question)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $question->question_text }}</td>
                                        <td>{{ Str::limit($question->answer_text, 100) }}</td>
                                        <td>
                                            <a href="{{ route('admin.faq.edit', $question->id) }}"
                                                class="btn btn-sm btn-info">Edit</a>
                                            <form action="{{ route('admin.faq.destroy', $question->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button onclick="return confirm('Delete this FAQ?')"
                                                    class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Create/Edit Modal -->
                <div class="modal fade" id="faqModal" tabindex="-1">
                    <div class="modal-dialog">
                        <form id="faqForm">
                            @csrf
                            <input type="hidden" name="id" id="faq_id">
                            <div class="modal-content bg-dark text-white">
                                <div class="modal-header">
                                    <h5 class="modal-title">FAQ</h5>
                                    <button type="button" class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group mb-3">
                                        <label>Question</label>
                                        <input type="text" name="question_text" id="question_text" class="form-control"
                                            required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Answer</label>
                                        <textarea name="answer_text" id="answer_text" class="form-control" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success">Save FAQ</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#faqTable').DataTable();
        });
    </script>
@endsection
