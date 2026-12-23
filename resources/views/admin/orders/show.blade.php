<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <title>Order #{{ $orderId }} | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="orders" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header /><main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
          <div class="bg-white p-4 sm:p-6 rounded-2xl w-full">
            <div class="pb-4 flex flex-wrap justify-between items-center gap-4">
              <div class="flex items-center gap-2">
                <a
                  class="text-light-primary-text hover:bg-gray-200 size-8 rounded-full flex items-center justify-center transition-colors"
                  href="{{ route('admin.orders.index') }}"
                  aria-label="Back to orders"
                  ><svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    class="w-6 h-6"
                  >
                    <path
                      fill="currentColor"
                      fill-rule="evenodd"
                      d="m2.876 12 .005.115.002.014.003.048c.042.404.22.755.366.997.185.308.43.617.687.908.518.585 1.186 1.207 1.825 1.762a45 45 0 0 0 2.508 2.016l.045.034.012.008.003.002.001.001h.001v.001a1.126 1.126 0 0 0 1.334-1.812l-.002-.001-.01-.008-.039-.028a44 44 0 0 1-2.379-1.912c-.392-.34-.771-.69-1.104-1.02H20a1.126 1.126 0 0 0 0-2.25H6.134c.333-.33.712-.679 1.104-1.02a43 43 0 0 1 2.378-1.912l.04-.028.009-.008h.002l.089-.074a1.125 1.125 0 0 0-1.423-1.74v.002h-.002l-.003.003-.012.009-.045.033a32 32 0 0 0-.745.57c-.478.372-1.119.887-1.763 1.446-.64.555-1.307 1.177-1.824 1.762-.257.291-.501.6-.687.908-.146.242-.324.593-.366.997l-.003.047a1 1 0 0 0-.007.13"
                      clip-rule="evenodd"
                    ></path></svg
                ></a>
                <div>
                  <h2
                    class="text-lg sm:text-xl font-bold text-light-primary-text"
                  >
                    Order #{{ $orderId }}
                  </h2>
                  <div
                    class="flex items-center gap-2 text-xs text-light-secondary-text"
                  >
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-primary"
                      >Dashboard</a
                    >
                    <span>&gt;</span>
                    <a href="{{ route('admin.orders.index') }}" class="hover:text-primary"
                      >Orders</a
                    >
                    <span>&gt;</span>
                    <span class="font-semibold text-light-primary-text"
                      >#{{ $orderId }}</span
                    >
                  </div>
                </div>
              </div>
              <div class="flex flex-wrap items-center gap-2.5">
                <a
                  href="{{ route('admin.orders.index') }}"
                  class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-1 h-7.5 text-[13px] leading-5.5"
                >
                  Back
                </a>
                <button
                  type="button"
                  id="download-invoice-btn"
                  class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none bg-primary text-white hover:bg-primary-dark px-4 py-1 h-7.5 text-[13px] leading-5.5"
                >
                  Download Invoice PDF
                </button>
              </div>
            </div>

            <div class="space-y-4 sm:space-y-6">
              <!-- Order Details Card -->
              <div class="border border-gray-500/20 rounded-2xl pb-4 sm:pb-6">
                <div
                  class="py-4 px-4 sm:px-6 border-b border-gray-500/20 flex flex-wrap items-center justify-between gap-3"
                >
                  <h3 class="text-lg font-bold text-light-primary-text">
                    Order Details
                  </h3>
                  <div class="flex flex-wrap items-center gap-2">
                    <select
                      id="order-status-select"
                      aria-label="Order status"
                      class="h-9 rounded-full border border-gray-500/20 bg-gray-100 px-3 text-sm text-light-primary-text focus:border-primary focus:outline-none"
                    >
                      <option value="Pending">Pending</option>
                      <option value="Processing">Processing</option>
                      <option value="Shipped">Shipped</option>
                      <option value="Delivered" selected>Delivered</option>
                      <option value="Cancelled">Cancelled</option>
                    </select>
                    <select
                      id="payment-status-select"
                      aria-label="Payment status"
                      class="h-9 rounded-full border border-gray-500/20 bg-gray-100 px-3 text-sm text-light-primary-text focus:border-primary focus:outline-none"
                    >
                      <option value="Initiated">Initiated</option>
                      <option value="Paid" selected>Paid</option>
                      <option value="Failed">Failed</option>
                      <option value="Refunded">Refunded</option>
                    </select>
                    <button
                      type="button"
                      id="update-order-btn"
                      class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none bg-primary text-white hover:bg-primary-dark px-4 py-1 h-9 text-[13px]"
                    >
                      Update
                    </button>
                  </div>
                </div>

                <div class="p-4 sm:p-6">
                  <div class="w-full">
                    <div
                      class="flex flex-wrap items-center justify-between gap-3 mb-6"
                    >
                      <h2
                        class="text-lg sm:text-xl font-bold text-light-primary-text"
                      >
                        #{{ $orderId }}
                      </h2>
                      <div class="flex flex-wrap items-center gap-2">
                        <span
                          class="px-2.5 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-transparent border border-primary text-primary"
                          >PAYPAL</span
                        >
                        <span
                          id="payment-status-badge"
                          class="px-2.5 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                          >Paid</span
                        >
                        <span
                          id="order-status-badge"
                          class="px-2.5 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                          >Delivered</span
                        >
                      </div>
                    </div>

                    <div
                      class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6"
                    >
                      <div class="rounded-2xl p-4 sm:p-6 bg-accent-1/60">
                        <p
                          class="text-xs font-semibold text-light-secondary-text mb-2"
                        >
                          Placed On
                        </p>
                        <p class="text-lg font-bold text-light-primary-text">
                          12 Sept, 2027
                        </p>
                        <p class="text-xs text-light-secondary-text mt-1">
                          05:38 AM
                        </p>
                      </div>
                      <div class="rounded-2xl p-4 sm:p-6 bg-accent-4/60">
                        <p
                          class="text-xs font-semibold text-light-secondary-text mb-2"
                        >
                          Total Amount
                        </p>
                        <p
                          id="order-total-display"
                          class="text-lg font-bold text-light-primary-text"
                        >
                          $560.00
                        </p>
                        <p class="text-xs text-light-secondary-text mt-1">
                          7 items
                        </p>
                      </div>
                      <div class="rounded-2xl p-4 sm:p-6 bg-accent-7/60">
                        <p
                          class="text-xs font-semibold text-light-secondary-text mb-2"
                        >
                          Delivery Date
                        </p>
                        <p class="text-lg font-bold text-light-primary-text">
                          12 Sept, 2027
                        </p>
                      </div>
                      <div
                        class="rounded-2xl p-4 sm:p-6 bg-gray-100 border border-gray-500/20"
                      >
                        <p
                          class="text-xs font-semibold text-light-secondary-text mb-2"
                        >
                          Shipments
                        </p>
                        <p
                          id="order-shipments-badge"
                          class="text-lg font-bold text-light-primary-text"
                        >
                          0
                        </p>
                      </div>
                    </div>

                    <div
                      class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mt-6 pt-6 border-t border-gray-500/20"
                    >
                      <div>
                        <p
                          class="text-sm font-bold text-light-primary-text mb-2"
                        >
                          Billing Address
                        </p>
                        <p
                          class="text-sm font-semibold text-light-primary-text"
                        >
                          Jenny Wilson
                        </p>
                        <p class="text-sm text-light-secondary-text">
                          3517 W. Gray St. Utica
                        </p>
                        <p class="text-sm text-light-secondary-text">
                          Pennsylvania 57867 &bull; (405) 555-0128
                        </p>
                        <p class="text-sm text-light-secondary-text">
                          United States
                        </p>
                      </div>
                      <div>
                        <p
                          class="text-sm font-bold text-light-primary-text mb-2"
                        >
                          Shipping Address
                        </p>
                        <p
                          class="text-sm font-semibold text-light-primary-text"
                        >
                          Jenny Wilson
                        </p>
                        <p class="text-sm text-light-secondary-text">
                          3517 W. Gray St. Utica
                        </p>
                        <p class="text-sm text-light-secondary-text">
                          Pennsylvania 57867 &bull; (405) 555-0128
                        </p>
                        <p class="text-sm text-light-secondary-text">
                          United States
                        </p>
                      </div>
                    </div>
                  </div>
                </div>

                <div
                  class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 px-4 sm:px-6"
                >
                  <div class="lg:col-span-2">
                    <div
                      class="w-full overflow-hidden border border-gray-500/20 rounded-2xl"
                    >
                      <div
                        class="py-3.5 px-4 sm:px-5 border-b border-gray-500/20 flex items-center justify-between"
                      >
                        <h4
                          class="text-base font-bold text-light-primary-text"
                        >
                          Order Items
                        </h4>
                        <span
                          class="px-2.5 py-1 inline-flex items-center justify-center rounded-full text-xs font-medium bg-gray-100 text-light-secondary-text"
                          >7 items</span
                        >
                      </div>
                      <div class="relative w-full overflow-auto">
                        <table class="w-full caption-bottom text-sm">
                          <thead class="[&amp;_tr]:border-b">
                            <tr
                              class="transition-colors bg-gray-100 hover:bg-gray-100 border-b border-gray-500/20"
                            >
                              <th
                                class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold pl-6"
                              >
                                Product
                              </th>
                              <th
                                class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                              >
                                SKU
                              </th>
                              <th
                                class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                              >
                                Qty
                              </th>
                              <th
                                class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                              >
                                Unit
                              </th>
                              <th
                                class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold pr-6"
                              >
                                Total
                              </th>
                            </tr>
                          </thead>
                          <tbody
                            id="order-items-tbody"
                            class="[&amp;_tr:last-child]:border-0"
                          >
                            <tr
                              class="transition-colors border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                            >
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle pl-6 py-2.5 whitespace-nowrap"
                              >
                                <div class="flex items-center gap-3">
                                  <div
                                    class="w-10 h-10 rounded-lg shrink-0 relative overflow-hidden"
                                  >
                                    <img
                                      alt="Product 1"
                                      loading="lazy"
                                      decoding="async"
                                      class="object-cover w-full h-full"
                                      src="{{ asset('assets/images/image94b7.png') }}?url=%2Fimages%2Fproducts%2F04.png&amp;w=3840&amp;q=75"
                                    />
                                  </div>
                                  <div>
                                    <p
                                      class="text-sm font-medium text-light-primary-text"
                                    >
                                      Product 1
                                    </p>
                                    <p
                                      class="text-xs text-light-secondary-text"
                                    >
                                      Cloth
                                    </p>
                                  </div>
                                </div>
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                #23453
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                1
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                $20.00
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 font-medium text-light-primary-text pr-6"
                              >
                                $20.00
                              </td>
                            </tr>
                            <tr
                              class="transition-colors border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                            >
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle pl-6 py-2.5 whitespace-nowrap"
                              >
                                <div class="flex items-center gap-3">
                                  <div
                                    class="w-10 h-10 rounded-lg shrink-0 relative overflow-hidden"
                                  >
                                    <img
                                      alt="Product 2"
                                      loading="lazy"
                                      decoding="async"
                                      class="object-cover w-full h-full"
                                      src="{{ asset('assets/images/imagee8f4.png') }}?url=%2Fimages%2Fproducts%2F05.png&amp;w=3840&amp;q=75"
                                    />
                                  </div>
                                  <div>
                                    <p
                                      class="text-sm font-medium text-light-primary-text"
                                    >
                                      Product 2
                                    </p>
                                    <p
                                      class="text-xs text-light-secondary-text"
                                    >
                                      Cloth
                                    </p>
                                  </div>
                                </div>
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                #23454
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                2
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                $20.00
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 font-medium text-light-primary-text pr-6"
                              >
                                $40.00
                              </td>
                            </tr>
                            <tr
                              class="transition-colors border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                            >
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle pl-6 py-2.5 whitespace-nowrap"
                              >
                                <div class="flex items-center gap-3">
                                  <div
                                    class="w-10 h-10 rounded-lg shrink-0 relative overflow-hidden"
                                  >
                                    <img
                                      alt="Product 3"
                                      loading="lazy"
                                      decoding="async"
                                      class="object-cover w-full h-full"
                                      src="{{ asset('assets/images/image8047.png') }}?url=%2Fimages%2Fproducts%2F06.png&amp;w=3840&amp;q=75"
                                    />
                                  </div>
                                  <div>
                                    <p
                                      class="text-sm font-medium text-light-primary-text"
                                    >
                                      Product 3
                                    </p>
                                    <p
                                      class="text-xs text-light-secondary-text"
                                    >
                                      Cloth
                                    </p>
                                  </div>
                                </div>
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                #23455
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                3
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                $20.00
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 font-medium text-light-primary-text pr-6"
                              >
                                $60.00
                              </td>
                            </tr>
                            <tr
                              class="transition-colors border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                            >
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle pl-6 py-2.5 whitespace-nowrap"
                              >
                                <div class="flex items-center gap-3">
                                  <div
                                    class="w-10 h-10 rounded-lg shrink-0 relative overflow-hidden"
                                  >
                                    <img
                                      alt="Product 4"
                                      loading="lazy"
                                      decoding="async"
                                      class="object-cover w-full h-full"
                                      src="{{ asset('assets/images/image10ad.png') }}?url=%2Fimages%2Fproducts%2F07.png&amp;w=3840&amp;q=75"
                                    />
                                  </div>
                                  <div>
                                    <p
                                      class="text-sm font-medium text-light-primary-text"
                                    >
                                      Product 4
                                    </p>
                                    <p
                                      class="text-xs text-light-secondary-text"
                                    >
                                      Cloth
                                    </p>
                                  </div>
                                </div>
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                #23456
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                1
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                $80.00
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 font-medium text-light-primary-text pr-6"
                              >
                                $80.00
                              </td>
                            </tr>
                            <tr
                              class="transition-colors border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                            >
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle pl-6 py-2.5 whitespace-nowrap"
                              >
                                <div class="flex items-center gap-3">
                                  <div
                                    class="w-10 h-10 rounded-lg shrink-0 relative overflow-hidden"
                                  >
                                    <img
                                      alt="Product 5"
                                      loading="lazy"
                                      decoding="async"
                                      class="object-cover w-full h-full"
                                      src="{{ asset('assets/images/image8bd2.png') }}?url=%2Fimages%2Fproducts%2F08.png&amp;w=3840&amp;q=75"
                                    />
                                  </div>
                                  <div>
                                    <p
                                      class="text-sm font-medium text-light-primary-text"
                                    >
                                      Product 5
                                    </p>
                                    <p
                                      class="text-xs text-light-secondary-text"
                                    >
                                      Cloth
                                    </p>
                                  </div>
                                </div>
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                #23457
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                2
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                $50.00
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 font-medium text-light-primary-text pr-6"
                              >
                                $100.00
                              </td>
                            </tr>
                            <tr
                              class="transition-colors border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                            >
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle pl-6 py-2.5 whitespace-nowrap"
                              >
                                <div class="flex items-center gap-3">
                                  <div
                                    class="w-10 h-10 rounded-lg shrink-0 relative overflow-hidden"
                                  >
                                    <img
                                      alt="Product 6"
                                      loading="lazy"
                                      decoding="async"
                                      class="object-cover w-full h-full"
                                      src="{{ asset('assets/images/image72ab.png') }}?url=%2Fimages%2Fproducts%2F09.png&amp;w=3840&amp;q=75"
                                    />
                                  </div>
                                  <div>
                                    <p
                                      class="text-sm font-medium text-light-primary-text"
                                    >
                                      Product 6
                                    </p>
                                    <p
                                      class="text-xs text-light-secondary-text"
                                    >
                                      Cloth
                                    </p>
                                  </div>
                                </div>
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                #23458
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                3
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                $40.00
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 font-medium text-light-primary-text pr-6"
                              >
                                $120.00
                              </td>
                            </tr>
                            <tr
                              class="transition-colors border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                            >
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle pl-6 py-2.5 whitespace-nowrap"
                              >
                                <div class="flex items-center gap-3">
                                  <div
                                    class="w-10 h-10 rounded-lg shrink-0 relative overflow-hidden"
                                  >
                                    <img
                                      alt="Product 7"
                                      loading="lazy"
                                      decoding="async"
                                      class="object-cover w-full h-full"
                                      src="{{ asset('assets/images/image3a13.png') }}?url=%2Fimages%2Fproducts%2F10.png&amp;w=3840&amp;q=75"
                                    />
                                  </div>
                                  <div>
                                    <p
                                      class="text-sm font-medium text-light-primary-text"
                                    >
                                      Product 7
                                    </p>
                                    <p
                                      class="text-xs text-light-secondary-text"
                                    >
                                      Cloth
                                    </p>
                                  </div>
                                </div>
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                #23459
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                1
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 text-light-secondary-text"
                              >
                                $140.00
                              </td>
                              <td
                                class="px-3 first:pl-5 last:pr-5 align-middle text-sm whitespace-nowrap py-2.5 font-medium text-light-primary-text pr-6"
                              >
                                $140.00
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <div class="lg:col-span-1">
                    <div class="bg-accent-2 rounded-2xl p-4 sm:p-6 w-full">
                      <h3
                        class="text-lg sm:text-xl font-bold text-light-primary-text mb-4 sm:mb-6"
                      >
                        Summary
                      </h3>
                      <div class="space-y-3 mb-6">
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text"
                            >Order ID</span
                          >
                          <span class="font-semibold text-light-primary-text"
                            >#{{ $orderId }}</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text">Status</span>
                          <span
                            id="summary-status-badge"
                            class="px-2.5 py-0.5 inline-flex items-center justify-center rounded-full text-xs font-semibold bg-primary-alpha-16 text-primary-dark"
                            >Delivered</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text"
                            >Payment Method</span
                          >
                          <span class="font-semibold text-light-primary-text"
                            >PAYPAL</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text"
                            >Payment Status</span
                          >
                          <span
                            id="summary-payment-badge"
                            class="px-2.5 py-0.5 inline-flex items-center justify-center rounded-full text-xs font-semibold bg-primary-alpha-16 text-primary-dark"
                            >Paid</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text"
                            >Gateway Order</span
                          >
                          <span
                            class="font-mono text-xs text-light-primary-text"
                            >order_U8FjJt9rjDE4UB</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text"
                            >Transaction ID</span
                          >
                          <span class="font-medium text-light-primary-text"
                            >â€”</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text"
                            >Shipments</span
                          >
                          <span
                            id="summary-shipments-badge"
                            class="px-2.5 py-0.5 inline-flex items-center justify-center rounded-full text-xs font-semibold bg-white text-light-primary-text"
                            >0</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text"
                            >Refund Status</span
                          >
                          <span
                            class="px-2.5 py-0.5 inline-flex items-center justify-center rounded-full text-xs font-semibold bg-white text-light-secondary-text"
                            >NONE</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text"
                            >Refunded Total</span
                          >
                          <span class="font-medium text-light-primary-text"
                            >$0.00</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text">Created</span>
                          <span class="font-medium text-light-primary-text"
                            >12 Sept, 2027</span
                          >
                        </div>
                        <div class="flex items-center justify-between text-sm">
                          <span class="text-light-secondary-text">Updated</span>
                          <span
                            id="summary-updated-date"
                            class="font-medium text-light-primary-text"
                            >12 Sept, 2027</span
                          >
                        </div>
                      </div>

                      <div class="border-t border-gray-500/20 pt-3 mb-4">
                        <div class="flex items-center justify-between">
                          <span
                            class="text-lg font-bold leading-7 text-light-primary-text"
                            >Total</span
                          >
                          <span
                            id="summary-total-display"
                            class="text-lg font-bold leading-7 text-light-primary-text"
                            >$560.00</span
                          >
                        </div>
                      </div>

                      <div class="bg-white rounded-xl p-4 space-y-3">
                        <div>
                          <label
                            for="cancel-reason-input"
                            class="block text-xs font-semibold text-light-primary-text mb-1.5"
                            >Cancel Reason</label
                          >
                          <textarea
                            id="cancel-reason-input"
                            rows="2"
                            placeholder="Reason (optional)"
                            class="w-full rounded-2xl border border-gray-500/20 bg-gray-100 p-3 text-sm text-light-primary-text focus:border-primary focus:outline-none resize-none"
                          ></textarea>
                        </div>
                        <button
                          type="button"
                          id="cancel-order-btn"
                          class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed bg-error text-white hover:opacity-90 w-full h-9 text-sm"
                        >
                          Cancel Order
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Shipments Card -->
              <div class="border border-gray-500/20 rounded-2xl w-full">
                <div
                  class="py-4 px-4 sm:px-6 border-b border-gray-500/20 flex flex-wrap items-center justify-between gap-3"
                >
                  <h3 class="text-lg sm:text-xl font-bold text-light-primary-text">
                    Shipments
                  </h3>
                  <button
                    type="button"
                    id="add-shipment-btn"
                    class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none bg-primary text-white hover:bg-primary-dark px-4 py-1 h-9 text-sm"
                  >
                    + Add Shipment
                  </button>
                </div>
                <div class="relative w-full overflow-auto">
                  <table class="w-full caption-bottom text-sm">
                    <thead class="[&amp;_tr]:border-b">
                      <tr
                        class="transition-colors bg-gray-100 hover:bg-gray-100 border-b border-gray-500/20"
                      >
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                        >
                          Partner
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                        >
                          Tracking
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                        >
                          Tracking URL
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                        >
                          Status
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                        >
                          Shipped
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                        >
                          Delivered
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                        >
                          Tracking Events
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold"
                        >
                          Actions
                        </th>
                      </tr>
                    </thead>
                    <tbody id="shipments-tbody">
                      <tr id="shipments-empty-row">
                        <td
                          colspan="8"
                          class="px-4 py-10 text-center text-sm text-light-secondary-text"
                        >
                          No shipments yet. Click "Add Shipment" to create one.
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Customer Information Card (Original Sellzy Card) -->
              <div class="border border-gray-500/20 rounded-2xl w-full">
                <h3
                  class="text-lg sm:text-xl font-bold text-light-primary-text py-4 px-6 border-b border-gray-500/20"
                >
                  Customer Information
                </h3>
                <div
                  class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 p-4 sm:p-6"
                >
                  <div
                    class="size-20 sm:size-25 ring-2 ring-white rounded-lg relative overflow-hidden shrink-0"
                  >
                    <img
                      alt="Customer Avatar"
                      loading="lazy"
                      decoding="async"
                      class="object-cover rounded-lg w-full h-full"
                      src="{{ asset('assets/images/imageea84.png') }}?url=%2Fimages%2Fuser%2Fuser_10.png&amp;w=3840&amp;q=75"
                    />
                  </div>
                  <div class="flex-1">
                    <h4 class="text-xl font-bold text-light-primary-text mb-3">
                      Jenny Wilson
                    </h4>
                    <div class="flex flex-wrap gap-y-2 gap-x-5">
                      <div
                        class="flex items-center gap-2 text-light-primary-text"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          fill="none"
                          class="size-4 shrink-0"
                        >
                          <path
                            fill="currentColor"
                            d="M6.047 1.608c1.306-.033 2.6-.033 3.905 0 1.027.025 1.88.045 2.566.165.72.125 1.332.371 1.85.891.515.517.76 1.12.884 1.83.117.674.132 1.508.153 2.506q.021 1 0 2c-.021.998-.036 1.832-.153 2.506-.123.71-.369 1.312-.884 1.83-.518.52-1.13.765-1.85.89-.686.12-1.539.14-2.566.166-1.306.033-2.6.033-3.905 0-1.027-.026-1.88-.046-2.566-.165-.72-.126-1.33-.372-1.85-.892-.514-.517-.76-1.12-.883-1.829C.631 10.832.615 9.998.594 9A47 47 0 0 1 .594 7c.021-.999.037-1.832.154-2.506.123-.71.369-1.313.884-1.83.518-.52 1.13-.766 1.85-.891.686-.12 1.538-.14 2.565-.165m4.38 5.656c-.868.492-1.617.82-2.427.82s-1.56-.328-2.428-.82L2.158 5.329c-.035.448-.05.997-.064 1.703q-.021.969 0 1.936c.022 1.044.038 1.745.132 2.281.086.5.23.788.468 1.028.236.236.526.382 1.044.472.552.096 1.274.117 2.346.144a76 76 0 0 0 3.831 0c1.072-.027 1.794-.048 2.346-.144.518-.09.808-.236 1.044-.472.238-.24.381-.527.468-1.028.094-.536.11-1.237.133-2.281a45 45 0 0 0 0-1.936 31 31 0 0 0-.066-1.703zm-.512-4.156a76 76 0 0 0-3.831 0c-1.072.027-1.794.046-2.346.142-.517.09-.808.236-1.044.473a2 2 0 0 0-.11.124L6.31 5.959c.83.47 1.29.624 1.689.624.398 0 .857-.154 1.687-.624l3.727-2.112a2 2 0 0 0-.11-.124c-.235-.237-.526-.383-1.043-.473-.552-.096-1.274-.115-2.346-.142"
                          ></path>
                        </svg>
                        <span class="text-sm">jackson.graham@example.com</span>
                      </div>
                      <div
                        class="flex items-center gap-2 text-light-primary-text"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          fill="none"
                          class="size-4 shrink-0"
                        >
                          <path
                            fill="currentColor"
                            d="M2.306.958C2.67.662 3.128.516 3.595.613c.46.095.817.402 1.033.79l.582 1.045c.223.399.421.751.55 1.061.138.327.228.672.187 1.062-.04.39-.2.709-.402 1-.19.277-.457.581-.757.925L3.443 8.041a14.7 14.7 0 0 0 4.515 4.516l1.545-1.346c.345-.3.65-.566.926-.757.292-.201.61-.361 1-.402.39-.04.734.05 1.061.188.31.13.663.327 1.062.55l1.045.581c.387.216.694.573.79 1.034.096.466-.05.926-.346 1.29-.978 1.2-2.56 1.981-4.237 1.643-.99-.2-1.965-.533-3.139-1.206-2.349-1.347-4.452-3.452-5.798-5.798C1.194 7.161.862 6.184.662 5.196c-.338-1.677.443-3.26 1.644-4.238m9.278 10.586c-.049.005-.128.024-.303.145-.19.132-.422.332-.793.654l-1.12.974a8 8 0 0 0 1.733.55c1.021.206 2.075-.258 2.778-1.12.012-.015.017-.03.023-.039q-.013-.011-.036-.026l-1.044-.582c-.428-.239-.697-.387-.91-.477-.197-.082-.279-.084-.328-.079m-8.33-9.423C2.39 2.825 1.925 3.877 2.131 4.9c.113.56.277 1.115.55 1.731l.974-1.119c.322-.37.523-.601.655-.792.12-.175.14-.255.144-.304.005-.049.004-.13-.078-.327-.09-.214-.238-.482-.476-.91l-.583-1.045q-.015-.024-.028-.036-.016.008-.037.024"
                          ></path>
                        </svg>
                        <span class="text-sm">(405) 555-0128</span>
                      </div>
                      <div
                        class="flex items-center gap-2 text-light-primary-text"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="15"
                          fill="none"
                          class="size-4 shrink-0"
                        >
                          <path
                            fill="currentColor"
                            d="M6.752 0c2.645 0 5.172 1.563 6.232 4.041.988 2.31.447 4.287-.653 5.954-1.064 1.61-2.707 3.013-3.99 4.214-.43.403-1 .624-1.59.624-.589 0-1.16-.221-1.59-.624l-.001-.002c-1.278-1.203-2.923-2.605-3.987-4.213C.072 8.33-.47 6.354.518 4.041 1.578 1.563 4.107 0 6.752 0m0 1.5c-2.079 0-4.043 1.236-4.854 3.132-.74 1.732-.375 3.173.526 4.535.94 1.42 2.394 2.658 3.764 3.948.147.138.35.218.564.218s.416-.08.564-.219c1.371-1.284 2.826-2.525 3.764-3.945.9-1.364 1.265-2.808.525-4.537C10.795 2.736 8.83 1.5 6.752 1.5M6.75 3.667a3.084 3.084 0 1 1 0 6.168 3.084 3.084 0 0 1 0-6.168m0 1.5a1.583 1.583 0 1 0 0 3.167 1.583 1.583 0 0 0 0-3.167"
                          ></path>
                        </svg>
                        <span class="text-sm"
                          >3517 W. Gray St. Utica, Pennsylvania 57867</span
                        >
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Order Tracking Card (Original Sellzy Card) -->
              <div class="border border-gray-500/20 rounded-2xl w-full">
                <h3
                  class="text-lg sm:text-xl font-bold text-light-primary-text py-4 px-4 sm:px-6 border-b border-gray-500/20"
                >
                  Order Tracking
                </h3>
                <div class="relative p-6">
                  <div class="relative flex gap-6 pb-12 last:pb-0">
                    <div
                      class="absolute left-[15px] top-3.5 -bottom-3.5 w-[2px] bg-primary"
                    ></div>
                    <div class="relative shrink-0">
                      <div
                        class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          viewBox="0 0 16 16"
                          fill="none"
                        >
                          <path
                            d="M12.3184 3.72959C12.8361 3.5377 13.4114 3.80175 13.6035 4.31944C13.7954 4.83692 13.5319 5.41224 13.0146 5.60459C12.3677 5.84464 11.6299 6.35667 10.8594 7.06456C10.0999 7.76229 9.36307 8.59866 8.71289 9.41514C8.0648 10.229 7.51449 11.0085 7.12598 11.5851C6.93219 11.8727 6.77937 12.1087 6.67578 12.2716C6.6242 12.3527 6.58469 12.416 6.55859 12.4581C6.5456 12.4791 6.53554 12.4958 6.5293 12.506C6.52636 12.5107 6.52381 12.5145 6.52246 12.5167L6.52148 12.5187C6.33788 12.8214 6.00736 13.0046 5.65332 13.0001C5.29923 12.9955 4.97362 12.8036 4.79785 12.4962C4.18229 11.4191 3.68932 10.963 3.42578 10.7784C3.31395 10.7001 3.24206 10.6689 3.21582 10.6593C2.71884 10.6012 2.33305 10.1797 2.33301 9.66709C2.33301 9.11481 2.78072 8.66709 3.33301 8.66709V9.46592C3.33315 8.70657 3.33395 8.66895 3.33496 8.66709H3.35254C3.35891 8.66723 3.3662 8.66782 3.37305 8.66807C3.38717 8.66859 3.40282 8.66882 3.41895 8.67002C3.45164 8.67247 3.48892 8.67658 3.5293 8.68272C3.61049 8.69511 3.70616 8.71693 3.81348 8.75108C4.02964 8.81994 4.28717 8.9395 4.57324 9.13975C4.9032 9.3708 5.26625 9.70819 5.6543 10.1935C6.04611 9.62297 6.55752 8.91113 7.14844 8.16905C7.83641 7.3051 8.64411 6.38364 9.50586 5.5919C10.3564 4.81045 11.3185 4.10061 12.3184 3.72959ZM3.27051 10.6651C3.27901 10.6658 3.28873 10.6657 3.29883 10.6661C3.30395 10.6663 3.30992 10.667 3.31543 10.6671H3.33105L3.33203 10.6661C3.30651 10.6661 3.2809 10.6651 3.25586 10.6632C3.26029 10.6637 3.26553 10.6648 3.27051 10.6651Z"
                            fill="white"
                          ></path>
                        </svg>
                      </div>
                    </div>
                    <div
                      class="flex-1 flex flex-col sm:flex-row sm:items-start justify-between gap-2 sm:gap-4 -mt-1"
                    >
                      <div>
                        <h4
                          class="text-sm font-semibold text-light-primary-text mb-1"
                        >
                          The packing has been started
                        </h4>
                        <p class="text-xs text-light-primary-text">
                          Confirmed by Gaston Lapierre
                        </p>
                      </div>
                      <span
                        class="text-sm font-normal text-light-secondary-text whitespace-nowrap"
                        >April 23, 2024, 09:40 am</span
                      >
                    </div>
                  </div>
                  <div class="relative flex gap-6 pb-12 last:pb-0">
                    <div class="relative shrink-0">
                      <div
                        class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center"
                      >
                        <div class="w-3 h-3 bg-white rounded-full"></div>
                      </div>
                    </div>
                    <div
                      class="flex-1 flex flex-col sm:flex-row sm:items-start justify-between gap-2 sm:gap-4 -mt-1"
                    >
                      <div>
                        <h4
                          class="text-sm font-semibold text-light-primary-text mb-1"
                        >
                          Delivered to customer
                        </h4>
                        <p class="text-xs text-light-primary-text">
                          Confirmed by courier
                        </p>
                      </div>
                      <span
                        class="text-sm font-normal text-light-secondary-text whitespace-nowrap"
                        >12 Sept, 2027, 05:38 am</span
                      >
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/order-detail.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>