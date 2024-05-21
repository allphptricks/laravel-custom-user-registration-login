@extends('auth.layouts')

@section('title')
Events Page
@endsection

@section('style') 
    <style> 
    
    </style> 
@endsection

@section('script')
    <script>
        const add_events = document.getElementById('add_events')
        add_events.addEventListener('show.bs.modal', event => {
        })
    </script>
@endsection




@section('content')
<div class="modal fade" id="add_events" tabindex="-1" aria-labelledby="add_eventsLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-header">
              <h1 class="modal-title fs-5" id="exampleModalLabel">Add New Event</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label for="event-name" class="col-form-label">Event Name:</label>
                  <input type="text" class="form-control" id="event-name" name="event_name" required>
              </div>
              <div class="mb-3">
                  <label for="event-description" class="col-form-label">Event Description:</label>
                  <textarea class="form-control" id="event-description" name="event_description" rows="4" required></textarea>
              </div>
             
              <div class="mb-3">
                  <label for="registration-end-date" class="col-form-label">Ending Registration Date:</label>
                  <input type="date" class="form-control" id="registration-end-date" name="registration_end_date" required>
              </div>
              <div class="mb-3">
                  <label for="image-poster" class="col-form-label">Image Poster:</label>
                  <input type="file" class="form-control-file" id="image-poster" name="image_poster" accept="image/*" required>
              </div>
              <div class="mb-3">
                  <label for="publish" class="col-form-label">Publish:</label>
                  <select class="form-control" id="publish" name="publish" required>
                      <option value="0">No</option>
                      <option value="1">Yes</option>
                  </select>
              </div>
          </div>
          <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Create Event</button>
          </div>
      </form>
      
      

      </div>
    </div>
  </div>

<div class="container-fluid">
  <div class="row">
    @include('dashboard.dashboard_nav')
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Events</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
          <div class="btn-group me-2">
            <button type="button" id="add_events" data-bs-toggle="modal" data-bs-target="#add_events" class="btn btn-sm btn-outline-secondary">Add</button>

            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1">
            <svg class="bi"><use xlink:href="#calendar3"></use></svg>
            This week
          </button>
        </div>
      </div>
      <div class="table-responsive small">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Header</th>
              <th scope="col">Header</th>
              <th scope="col">Header</th>
              <th scope="col">Header</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1,001</td>
              <td>random</td>
              <td>data</td>
              <td>placeholder</td>
              <td>text</td>
            </tr>
            <tr>
              <td>1,002</td>
              <td>placeholder</td>
              <td>irrelevant</td>
              <td>visual</td>
              <td>layout</td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
@endsection
