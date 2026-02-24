    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{asset('assets/admin/js/scripts.js')}}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Summernote -->
    <script src="{{asset('assets/admin/plugins/summernote/summernote-lite.min.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="{{asset('assets/admin/demo/chart-area-demo.js')}}"></script>
    <script src="{{asset('assets/admin/demo/chart-bar-demo.js')}}"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
    <script src="{{asset('assets/admin/js/datatables-simple-demo.js')}}"></script> -->

    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
    <!-- <script src="https://cdn.datatables.net/select/1.5.0/js/dataTables.select.min.js"></script> -->

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
    <script>
      $(document).ready(function() {
        $('#datatablesSimple').DataTable({
          select: true
        });
      });
    </script>
    <script>
      $(function() {
        // Summernote
        $('.textarea').summernote({
          placeholder: 'Hello stand alone ui',
          tabsize: 2,
          height: 150,
          // toolbar: [
          //   ['style', ['style']],
          //   ['font', ['bold', 'underline', 'clear']],
          //   ['color', ['color']],
          //   ['para', ['ul', 'ol', 'paragraph']],
          //   ['table', ['table']],
          //   ['insert', ['link', 'picture', 'video']],
          //   ['view', ['fullscreen', 'codeview', 'help']]
          // ]
        });
      })
      $("#galley_images").change(function() {
        readURL(this);
        //alert('test');
      });

      function readURL(input) {
        let filesArray = input.files;
        //console.log(filesArray);
        if (filesArray && filesArray.length > 0) {
          for (i = 0; i < filesArray.length; i++) {
            var reader = new FileReader();
            reader.onload = function(e) {
              $('.homeImages').append('<div id="imageDiv20" class="col-sm-3"><img src="' + e.target.result + '" alt="" height="100" width="100%" id="brand_icon"><div style="margin-top: 5px;"><div class="row"><div class="col-sm-6"><button style="background:red;border:none;color:white;border-radius:3px;" class="deletemedia" data-id="0" >Delete</button></div><div class="col-sm-6"><div style="text-align: right"><input type="checkbox" alt="" name="upload_image[]" value="Y" ></div></div></div></div></div>');
            }
            reader.readAsDataURL(filesArray[i]);
          }
        }
      }
      $(document).on('click', '.deletemedia', function(e) {
        e.preventDefault();
        swal({
            title: "Are you sure?",
            text: "Do you want to delete the media ?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((trueResponse) => {
            if (trueResponse) {
              let imageDivId = $(this).attr('data-id');
              if (imageDivId != 0) {

                var fdata = new FormData();
                fdata.append("_token", "{{ csrf_token() }}");
                fdata.append("encryptId", $(this).attr('data-encrypt'));

                $.ajax({
                  type: "POST",
                  contentType: false,
                  processData: false,
                  url: "{{-- route('admin.gallery_image_delete') --}}",
                  data: fdata,
                  success: function(response) {
                    if (response.has_error == 0) {
                      // $(document).Toasts('create', {
                      //         class: 'bg-info', 
                      //         title: 'Success',
                      //         body: response.msg,
                      //         delay: 3000,
                      //         autohide:true
                      // });
                      toastr.success(response.msg);
                      // alert(imageDivId);
                      $('#imageDiv' + imageDivId + '').remove();
                    } else {
                      // $(document).Toasts('create', {
                      //         class: 'bg-danger', 
                      //         title: 'Error',
                      //         body: response.msg,
                      //         delay: 3000,
                      //         autohide:true
                      // });
                      toastr.error(response.msg);
                    }
                  }
                });
              } else {
                $(this).parent().parent().parent().parent().remove();
                $(document).Toasts('create', {
                  class: 'bg-info',
                  title: 'Success',
                  body: "Successfully Removed.",
                  delay: 3000,
                  autohide: true
                });
              }

            }
          });
      });
    </script>
    <script>
      $(document).ready(function() {
        //var i = 1;
        oTable = $('#user-table').DataTable({
          processing: true,
          serverSide: true,
          "order": [
            [1, "desc"]
          ],
          ajax: {
            url: '{!! route("admin.user.list.table") !!}',
            data: function(d) {
              d.type = $('select[name=type]').val();
            }
          },
          columns: [
            // {
            //   data: 'id',
            //   name: 'id'
            // },
            // {
            //   "render": function() {
            //     return i++;
            //   }
            // },
            {
              data: null,
              orderable: false, //  MUST BE FALSE
              searchable: false, //  MUST BE FALSE
              render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
              }
            },
            {
              data: 'name',
              name: 'name'
            },
            {
              data: 'email',
              name: 'email'
            },
            {
              data: 'role',
              name: 'usertype',
              render: function(data) {
                if (data === 'doctor') return 'Doctor';
                if (data === 'medicine_partner') return 'Medicine Partner';
                if (data === 'patient') return 'Patient';
                return data;
              }
            },
            {
              data: 'status',
              name: 'status'
            },
            {
              data: 'action',
              name: 'action',
              orderable: false,
              searchable: false
            }
          ],
          drawCallback: function() {

          }
        });
        $('select[name="type"]').on("change", function(event) {
          oTable.draw();
          event.preventDefault();
        });
      });
      $(document).on('click', '.changeStatus', function(e) {
        e.preventDefault();
        let redirectUrl = $(this).data('redirect-url');
        //console.log(redirectUrl);
        //return false;
        var btnId = $(this).attr('id');
        swal({
            title: "Are you sure?",
            text: "Do you want to change the status?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((trueResponse) => {
            if (trueResponse) {
              $.ajax({
                url: redirectUrl,
                cache: false,
                success: function(response) {

                  if (response.has_error == 0) {
                    // $(document).toastr('create', {
                    //   class: 'bg-info',
                    //   title: 'Success',
                    //   body: response.msg,
                    //   delay: 3000,
                    //   autohide: true
                    // })
                    toastr.success('Succressfuuly changed status.', {
                      timeOut: 3000
                    })
                    if ($('#' + btnId).hasClass('btn-warning')) {
                      $('#' + btnId).removeClass('btn-warning');
                      $('#' + btnId).addClass('btn-success');
                      $('#' + btnId).html('Active');
                    } else {
                      $('#' + btnId).removeClass('btn-success');
                      $('#' + btnId).addClass('btn-warning');
                      $('#' + btnId).html('Inactive');
                    }
                  } else {
                    alert('Something went wrong ');
                  }
                }
              });
            }
          });
      });
      $(document).on('click', '.changeApprovalStatus', function(e) {
        e.preventDefault();
        let redirectUrl = $(this).data('redirect-url');
        //console.log(redirectUrl);
        //return false;
        var btnId = $(this).attr('id');
        swal({
            title: "Are you sure?",
            text: "Do you want to change the status?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((trueResponse) => {
            if (trueResponse) {
              $.ajax({
                url: redirectUrl,
                cache: false,
                success: function(response) {

                  if (response.has_error == 0) {
                    // $(document).toastr('create', {
                    //   class: 'bg-info',
                    //   title: 'Success',
                    //   body: response.msg,
                    //   delay: 3000,
                    //   autohide: true
                    // })
                    toastr.success('Succressfuuly changed status.', {
                      timeOut: 3000
                    })
                    if ($('#' + btnId).hasClass('btn-warning')) {
                      $('#' + btnId).removeClass('btn-warning');
                      $('#' + btnId).addClass('btn-success');
                      $('#' + btnId).html('Approved');
                      $('#' + btnId).prop('disabled', true);
                    } else {
                      $('#' + btnId).removeClass('btn-success');
                      $('#' + btnId).addClass('btn-warning');
                      $('#' + btnId).html('Need To Approval');
                    }
                  } else {
                    alert('Something went wrong ');
                  }
                }
              });
            }
          });
      });
      $(document).on('click', '.delete-alert-user', function(e) {
        e.preventDefault();
        var redirectUrl = $(this).data('redirect-url');
        // alert(redirectUrl)
        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this user!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((willDelete) => {
            if (willDelete) {
              window.location.href = redirectUrl;
            }
          });
      });
    </script>
    </body>

    </html>