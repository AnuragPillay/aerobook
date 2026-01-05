<div class="d-flex justify-content-end align-items-center mt-4 mb-2 me-3">
    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addAirportModal">
        
        <i class="bi bi-plus-lg "></i>
        <span>Add Airport</span>
        <i class="bi bi-airplane-fill fs-5 ms-1"></i>
        
    </button>
</div>
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">List of Airports</h4>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-primary text-center">
                    <tr>
                      <th style="width: 5%; height: fit-content;">ID</th>
                      <th style="width: 15%; height: fit-content;">Airport Name</th>
                      <th style="width: 22%; height: fit-content;">Airport Location</th>
                      <th style="width: 30%; height: fit-content;">Address</th> 
                      <th style="width: 22%; height: fit-content;">Actions</th>
                    </tr>
                </thead>
                <tbody id="airlineTableBody">
                    @forelse($airports as $airport)
                        <tr class="text-center">
                            <td>{{ $airport->airport_id }}</td>
                            <td class="text-start">{{ $airport->airport_name }}</td>
                            <td class="text-start">{{ $airport->airport_location }}</td>
                            <td class="text-start">{{ $airport->address }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning me-1 edit-airport-btn"
                                data-id="{{ $airport->id }}"
                                data-airport_id="{{ $airport->airport_id }}"
                                data-airport_name="{{ $airport->airport_name }}"
                                data-airport_location="{{ $airport->airport_location }}"
                                data-airport_address="{{ $airport->address }}">
                                <i class="fas fa-edit"></i> Edit
                                </button>

                                <form action="{{ route('admin.airports.delete', $airport->airport_id)  }}" method="POST" class="d-inline delete-airport-form">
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
                            <td colspan="4" class="text-center text-muted py-4">No airports found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class=" mt-3 pe-3 ps-3">
        {{ $airports->links()}} 
    </div>
</div>

<!-- Add Airport Modal -->
<div class="modal fade" id="addAirportModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addAirportForm">
        @csrf
        <div class="modal-header bg-dark text-white">
          <h5 class="modal-title">Add New Airport</h5>
        </div>

        <div class="modal-body">
          <!-- Airport Code -->
          <div class="mb-3">
            <label>Airport Code (e.g. DEL, JFK)</label>
            <input type="text" name="airport_id"  class="form-control" maxlength="5" required>
          </div>
          <!-- Airport Name -->
          <div class="mb-3">
            <label>Airport Name</label>
            <input type="text" name="airport_name" class="form-control" required>
          </div>
          <!-- Airport Location -->
          <div class="mb-3">
            <label>Airport Location</label>
            <input type="text" name="airport_location" class="form-control" required>
          </div>
          <!-- Full Address -->
          <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="2" required></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-dark">Save Airport</button>
          <button type="button" class="btn btn-success" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!--Edit Airport Modal -->
<div class="modal fade" id="editAirportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editAirportForm">
                @csrf
                <input type="hidden" name="airport_id" id="edit_airport_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Airport</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Airport Name</label>
                        <input type="text" name="airport_name" id="edit_airport_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Airport Location</label>
                        <input type="text" name="airport_location" id="edit_airport_location" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Address</label>
                        <input type="text" name="address" id="edit_airport_address" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark">Update Airport</button>
                </div>
            </form>
        </div>
    </div>
</div>

