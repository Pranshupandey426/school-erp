@extends('admin.layout.sidebar')
@section('content')
   <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
      <div class="main-content">
        <div class="page-content">
          <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
              <div class="col-12">
                <div
                  class="page-title-box d-sm-flex align-items-center justify-content-between"
                >
                 @if(Auth::guard('staff')->check())
    <h4 class="mb-sm-0">Welcome to our Panel... {{ Auth::guard('staff')->user()->name }}</h4>
@else
    <h4 class="mb-sm-0">Welcome Guest</h4>
@endif

                  <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                      <li class="breadcrumb-item">
                        <a href="javascript: void(0);">Space Studio</a>
                      </li>
                      <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                  </div>
                </div>
              </div>
            </div>
            <!-- end page title -->

            <div class="row">
              <div class="col-xl-12">
                <div class="row">
                  <div class="col-md-4">
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex">
                          <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">
                              Number of Sales
                            </p>
                            <h4 class="mb-0">1452</h4>
                          </div>
                          <div class="text-primary ms-auto">
                            <i class="ri-stack-line font-size-24"></i>
                          </div>
                        </div>
                      </div>

                      <div class="card-body border-top py-3">
                        <div class="text-truncate">
                          <span
                            class="badge bg-success-subtle text-success font-size-11"
                            ><i class="mdi mdi-menu-up"> </i> 2.4%
                          </span>
                          <span class="text-muted ms-2"
                            >From previous period</span
                          >
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex">
                          <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">
                              Sales Revenue
                            </p>
                            <h4 class="mb-0">AUD 38452</h4>
                          </div>
                          <div class="text-primary ms-auto">
                            <i class="ri-store-2-line font-size-24"></i>
                          </div>
                        </div>
                      </div>
                      <div class="card-body border-top py-3">
                        <div class="text-truncate">
                          <span
                            class="badge bg-success-subtle text-success font-size-11"
                            ><i class="mdi mdi-menu-up"> </i> 2.4%
                          </span>
                          <span class="text-muted ms-2"
                            >From previous period</span
                          >
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex">
                          <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">
                              Average Price
                            </p>
                            <h4 class="mb-0">AUD 15.4</h4>
                          </div>
                          <div class="text-primary ms-auto">
                            <i class="ri-briefcase-4-line font-size-24"></i>
                          </div>
                        </div>
                      </div>
                      <div class="card-body border-top py-3">
                        <div class="text-truncate">
                          <span
                            class="badge bg-success-subtle text-success font-size-11"
                            ><i class="mdi mdi-menu-up"> </i> 2.4%
                          </span>
                          <span class="text-muted ms-2"
                            >From previous period</span
                          >
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
                <!-- end row -->

               
              </div>

             
            </div>
            <!-- end row -->

            <!-- end row -->

            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <div class="dropdown float-end">
                      <a
                        href="#"
                        class="dropdown-toggle arrow-none card-drop"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                      >
                        <i class="mdi mdi-dots-vertical"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item"
                          >Sales Report</a
                        >
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item"
                          >Export Report</a
                        >
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item"
                          >Profit</a
                        >
                        <!-- item-->
                        <a href="javascript:void(0);" class="dropdown-item"
                          >Action</a
                        >
                      </div>
                    </div>

                    <h4 class="card-title mb-4">Latest Transactions</h4>

                    <div class="table-responsive">
                      <table
                        class="table table-centered datatable dt-responsive nowrap"
                        data-bs-page-length="5"
                        style="
                          border-collapse: collapse;
                          border-spacing: 0;
                          width: 100%;
                        "
                      >
                        <thead class="table-light">
                          <tr>
                            <th style="width: 20px">
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck"
                                  >&nbsp;</label
                                >
                              </div>
                            </th>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Billing Name</th>
                            <th>Total</th>
                            <th>Payment Status</th>
                            <th style="width: 120px">Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck1"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck1"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1572</a
                              >
                            </td>
                            <td>04 Apr, 2020</td>
                            <td>Walter Brown</td>

                            <td>$172</td>
                            <td>
                              <div
                                class="badge bg-success-subtle text-success font-size-12"
                              >
                                Paid
                              </div>
                            </td>
                            <td id="tooltip-container1">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container1"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container1"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck2"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck2"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1571</a
                              >
                            </td>
                            <td>03 Apr, 2020</td>
                            <td>Jimmy Barker</td>

                            <td>AUD 165</td>
                            <td>
                              <div
                                class="badge bg-warning-subtle text-warning font-size-12"
                              >
                                unpaid
                              </div>
                            </td>
                            <td id="tooltip-container2">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container2"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container2"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>

                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck3"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck3"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1570</a
                              >
                            </td>
                            <td>03 Apr, 2020</td>
                            <td>Donald Bailey</td>

                            <td>AUD 146</td>
                            <td>
                              <div
                                class="badge bg-success-subtle text-success font-size-12"
                              >
                                Paid
                              </div>
                            </td>
                            <td id="tooltip-container3">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container3"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container3"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck4"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck4"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1569</a
                              >
                            </td>
                            <td>02 Apr, 2020</td>
                            <td>Paul Jones</td>

                            <td>AUD 183</td>
                            <td>
                              <div
                                class="badge bg-success-subtle text-success font-size-12"
                              >
                                Paid
                              </div>
                            </td>
                            <td id="tooltip-container41">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container41"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container41"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck5"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck5"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1568</a
                              >
                            </td>
                            <td>01 Apr, 2020</td>
                            <td>Jefferson Allen</td>

                            <td>AUD 160</td>
                            <td>
                              <div
                                class="badge bg-danger-subtle text-danger font-size-12"
                              >
                                Chargeback
                              </div>
                            </td>
                            <td id="tooltip-container4">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container4"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container4"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck6"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck6"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1567</a
                              >
                            </td>
                            <td>31 Mar, 2020</td>
                            <td>Jeffrey Waltz</td>

                            <td>AUD 105</td>
                            <td>
                              <div
                                class="badge bg-warning-subtle text-warning font-size-12"
                              >
                                unpaid
                              </div>
                            </td>
                            <td id="tooltip-container5">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container5"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container5"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck7"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck7"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1566</a
                              >
                            </td>
                            <td>30 Mar, 2020</td>
                            <td>Jewel Buckley</td>

                            <td>AUD 112</td>
                            <td>
                              <div
                                class="badge bg-success-subtle text-success font-size-12"
                              >
                                Paid
                              </div>
                            </td>
                            <td id="tooltip-container6">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container6"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container6"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck8"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck8"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1565</a
                              >
                            </td>
                            <td>29 Mar, 2020</td>
                            <td>Jamison Clark</td>

                            <td>AUD 123</td>
                            <td>
                              <div
                                class="badge bg-success-subtle text-success font-size-12"
                              >
                                Paid
                              </div>
                            </td>
                            <td id="tooltip-container7">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container7"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container7"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck9"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck9"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1564</a
                              >
                            </td>
                            <td>28 Mar, 2020</td>
                            <td>Eddy Torres</td>

                            <td>AUD 141</td>
                            <td>
                              <div
                                class="badge bg-success-subtle text-success font-size-12"
                              >
                                Paid
                              </div>
                            </td>
                            <td id="tooltip-container8">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container8"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container8"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <div class="form-check">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  id="ordercheck10"
                                />
                                <label
                                  class="form-check-label mb-0"
                                  for="ordercheck10"
                                  >&nbsp;</label
                                >
                              </div>
                            </td>

                            <td>
                              <a
                                href="javascript: void(0);"
                                class="text-reset fw-bold"
                                >#NZ1563</a
                              >
                            </td>
                            <td>28 Mar, 2020</td>
                            <td>Frank Dean</td>

                            <td>AUD 164</td>
                            <td>
                              <div
                                class="badge bg-warning-subtle text-warning font-size-12"
                              >
                                unpaid
                              </div>
                            </td>
                            <td id="tooltip-container9">
                              <a
                                href="javascript:void(0);"
                                class="me-3 text-primary"
                                data-bs-container="#tooltip-container9"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit"
                                ><i class="mdi mdi-pencil font-size-18"></i
                              ></a>
                              <a
                                href="javascript:void(0);"
                                class="text-danger"
                                data-bs-container="#tooltip-container9"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete"
                                ><i class="mdi mdi-trash-can font-size-18"></i
                              ></a>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- end row -->
          </div>
        </div>
        <!-- End Page-content -->
    
@endsection