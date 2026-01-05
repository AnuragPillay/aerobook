<div class="d-flex justify-content-end align-items-center mt-4 mb-2 me-3">
    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addAirlineModal">
        <i class="bi bi-building-gear"></i><i class="bi bi-plus-lg"></i>
        <span>Add Airline</span>
    </button>
</div>
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">List of Airlines</h4>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-primary text-center">
                    <tr>
                        <th style="width: 5%;height:fit-content;">ID</th>
                        <th style="width: 15%;height:fit-content;">Airline Name</th>
                        <th style="width: 22%;height:fit-content;">Logo</th>
                        <th style="width: 22%;height:fit-content;">Support Email</th>
                        <th style="width: 20%;height:fit-content;">Support Phone</th>
                        <th style="width: 30%;height:fit-content;">Actions</th>
                    </tr>
                </thead>
                <tbody id="airlineTableBody">
                    @forelse($airlines as $airline)
                        <tr class="text-center">
                            <td>{{ $airline->id }}</td>
                            <td class="text-start">{{ $airline->airline_name }}</td>
                            <td class="text-start">
                                <img src="{{ asset('images/airlines/' . $airline->logo) }}" alt="Logo" class="img-fluid rounded" style="max-height: 50px;">
                            </td>
                            <td class="text-start">{{ $airline->support_email }}</td>
                            <td class="text-start">{{ $airline->support_phone }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning edit-airline-btn"
                                data-id="{{ $airline->id }}"
                                data-name="{{ $airline->airline_name }}"
                                data-email="{{ $airline->support_email }}"
                                data-phone="{{ $airline->support_phone }}"
                                data-logo="{{ asset('images/airlines/' . $airline->logo) }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>

                                <form action="{{ route('admin.airlines.delete', $airline->id) }}" method="POST" class="d-inline delete-airline-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No airlines found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class=" mt-3 pe-3 ps-3">
        {{ $airlines->links()}} 
    </div>
</div>

<!-- Add Airline Modal -->
<div class="modal fade" id="addAirlineModal" tabindex="-1" aria-labelledby="adAirlineModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="adAirlineModalLabel">Add New Airline</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addAirlineForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-body px-4 py-3">
          <div class="mb-3">
            <label class="form-label">Airline Name</label>
            <input type="text" class="form-control" name="airline_name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Logo</label>
            <input type="file" class="form-control" name="logo" accept="image/*" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Support Email</label>
            <input type="email" class="form-control" name="support_email" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Support Phone</label>
            <input type="text" class="form-control" name="support_phone" required>
          </div>
        </div>

        <div class="modal-footer px-4 py-3">
          <button type="submit" class="btn btn-primary rounded-3">Add Airline</button>
          <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Airline Modal -->
<div class="modal fade" id="editAirlineModal" tabindex="-1" aria-labelledby="editAirlineModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="editAirlineModalLabel">Edit Airline</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editAirlineForm" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="airline_id" id="editAirlineId">
        <div class="modal-body px-4 py-3">
          <div class="mb-3">
            <label class="form-label">Airline Name</label>
            <input type="text" class="form-control" name="airline_name" id="editAirlineName" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Logo (leave blank to keep current)</label>
            <input type="file" class="form-control" name="logo" accept="image/*">
            <img id="editLogoPreview" src="" alt="Current Logo" class="mt-2 rounded" style="max-height: 50px;">
          </div>

          <div class="mb-3">
            <label class="form-label">Support Email</label>
            <input type="email" class="form-control" name="support_email" id="editSupportEmail" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Support Phone</label>
            <input type="text" class="form-control" name="support_phone" id="editSupportPhone" required>
          </div>
        </div>

        <div class="modal-footer px-4 py-3">
          <button type="submit" class="btn btn-primary rounded-3">Update Airline</button>
          <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>





