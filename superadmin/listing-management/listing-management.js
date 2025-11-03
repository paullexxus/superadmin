let listingsTable;

$(document).ready(() => {
    // Initialize DataTable with server-side processing
    listingsTable = $('#listingsTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: 'api/get-listings.php',
      pageLength: 10,
      responsive: true,
      columns: [
        { data: 0 }, // ID
        { data: 1 }, // Name
        { data: 2 }, // Host
        { data: 3 }, // Type
        { data: 4 }, // Status
        { data: 5, orderable: false } // Actions
      ],
      order: [[0, 'desc']] // Sort by ID descending by default
    });

    // Wire global search input to DataTable
    $('#globalSearch').on('input', function() {
      listingsTable.search(this.value).draw();
    });

    // Handle form submission
    $('#listingForm').on('submit', e => {
      e.preventDefault();
      saveListing();
    });
  });
  
  // === Modal Controls ===
  function viewListing(id, btn) {
    $('#modalTitle').text('View Listing');
    // Fetch listing details
    $.getJSON('api/get-listing.php', { id: id })
      .done(function(res) {
        if (res.success) {
          const data = res.data;
          $('#listingId').val(data.id);
          $('#listingName').val(data.name);
          $('#listingHost').val(data.host);
          $('#listingType').val(data.type);
          $('#listingStatus').val(data.status);
          $('#listingNotes').val(data.notes || '');
          showModal('#listingModal');
        } else {
          Swal.fire('Error', res.error || 'Failed to load listing', 'error');
        }
      })
      .fail(() => Swal.fire('Error', 'Failed to fetch listing', 'error'));
  }

  function openCreateModal() {
    $('#modalTitle').text('Create Listing');
    $('#listingId').val('');
    $('#listingForm')[0].reset();
    showModal('#listingModal');
  }
  
  function editListing(id, btn) {
    $('#modalTitle').text('Edit Listing');
    viewListing(id, btn);
  }
  
  function closeListingModal() {
    const modal = $('#listingModal');
    modal.removeClass('show');
    setTimeout(() => {
      modal.hide();
      $('#listingForm')[0].reset();
    }, 300);
  }
  
  function closeHistoryModal() {
    const modal = $('#historyModal');
    modal.removeClass('show');
    setTimeout(() => modal.hide(), 300);
  }

  function showModal(modalId) {
    const modal = $(modalId);
    modal.show().addClass('show');
  }
  
  function viewHistory(id) {
    $('#historyList').html('<p class="text-muted">Loading history...</p>');
    $('#historyModal').fadeIn();
  }
  
  function refreshListings() {
    location.reload();
  }
  
  // === CRUD Operations ===
  function saveListing() {
    const formData = {
      id: $('#listingId').val(),
      name: $('#listingName').val().trim(),
      host: $('#listingHost').val().trim(),
      type: $('#listingType').val(),
      status: $('#listingStatus').val()
    };

    if (!formData.name || !formData.host) {
      Swal.fire('Error', 'Please enter both name and host', 'error');
      return;
    }

    $.post('api/update-listing.php', formData, function(res) {
      if (res.success) {
        Swal.fire('Success', 'Listing saved successfully', 'success')
          .then(() => {
            closeListingModal();
            refreshListings(); // Reload to show updated data
          });
      } else {
        Swal.fire('Error', res.error || 'Failed to save listing', 'error');
      }
    }, 'json').fail(() => {
      Swal.fire('Error', 'Request failed', 'error');
    });
  }
  
  function deleteListing(id, btn) {
    Swal.fire({
      title: 'Delete Listing?',
      text: 'This action cannot be undone.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      confirmButtonText: 'Delete'
    }).then(result => {
      if (result.isConfirmed) {
        // Call delete API
        $.post('api/delete-listing.php', { id: id }, function(res) {
          if (res.success) {
            // remove row from DataTable
            if (btn) {
              const row = $(btn).closest('tr');
              listingsTable.row(row).remove().draw();
            } else {
              location.reload();
            }
            Swal.fire('Deleted!', 'Listing has been deleted.', 'success');
          } else {
            Swal.fire('Error', res.error || 'Failed to delete listing', 'error');
          }
        }, 'json').fail(() => {
          Swal.fire('Error', 'Request failed', 'error');
        });
      }
    });
  }
  