<aside
  :class="sidebarToggle ? 'translate-x-0 lg:w-[90px]' : '-translate-x-full'"
  class="sidebar fixed left-0 top-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-hidden border-r border-gray-200 bg-white px-5 lg:static lg:translate-x-0 !bg-red-500"
>
  <!-- SIDEBAR HEADER -->
  <div
    :class="sidebarToggle ? 'justify-center' : 'justify-between'"
    class="flex items-center gap-2 pt-8 sidebar-header pb-7"
  >
    <a href="index.html">
      <span class="logo" :class="sidebarToggle ? 'hidden' : ''">
        <img class="dark:hidden" src="./images/logo/logo.png" alt="Logo" />
        <img
          class="hidden"
          src="./images/logo/logo-dark.svg"
          alt="Logo"
        />
      </span>

      <img
        class="logo-icon"
        :class="sidebarToggle ? 'lg:block' : 'hidden'"
        src="./images/logo/logo-icon.svg"
        alt="Logo"
      />
    </a>
  </div>
  <!-- SIDEBAR HEADER -->

  <div
    class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar"
  >
    <!-- Sidebar Menu -->
    <nav x-data="{selected: $persist('Dashboard')}">
      <!-- Menu Group -->
      <div>
        <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
          <span
            class="menu-group-title"
            :class="sidebarToggle ? 'lg:hidden' : ''"
          >
            MENU
          </span>

          <svg
            :class="sidebarToggle ? 'lg:block hidden' : 'hidden'"
            class="mx-auto fill-current menu-group-icon"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
              fill=""
            />
          </svg>
        </h3>

        <!-- Menu Item: Dashboard -->
<li>
  <a
    href="<?php echo e(route('admin.dashboard')); ?>"
    class="menu-item group"
    :class="page === 'dashboard' ? 'menu-item-active' : 'menu-item-inactive'"
    :aria-current="page === 'dashboard' ? 'page' : null"
  >
    <!-- same dashboard grid icon -->
    <svg
      :class="page === 'dashboard' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
      width="24" height="24" viewBox="0 0 24 24" fill="none"
      xmlns="http://www.w3.org/2000/svg"
    >
      <path fill-rule="evenodd" clip-rule="evenodd"
        d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V9C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 9V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V9C9.75 9.41421 9.41421 9.75 9 9.75H5.5C5.08579 9.75 4.75 9.41421 4.75 9V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7426 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V9C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 9V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 14.25 5.5V9C14.25 9.41421 14.5858 9.75 15 9.75H18.5C18.9142 9.75 19.25 9.41421 19.25 9V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7426 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z"
        fill="" />
    </svg>

    <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Dashboard</span>
  </a>
</li>

          <!-- Menu Item: Listings -->
<li class="mt-2">
  <a
    href="<?php echo e(route('admin.listings.index')); ?>"
    class="menu-item group"
    :class="page === 'listings' ? 'menu-item-active' : 'menu-item-inactive'"
    :aria-current="page === 'listings' ? 'page' : null"
  >
    <!-- icon (outline: no fill, stroke follows current color) -->
    <svg
      :class="page === 'listings' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
      class="stroke-current"
      width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
    >
      <path
        d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z"
        fill="none" style="fill:none"
        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
      />
    </svg>

    <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Listings</span>
  </a>
</li>
<!-- Menu Item: Categories -->
<li class="mt-2">
  <a
    href="<?php echo e(route('admin.categories.index')); ?>"
    class="menu-item group"
    :class="page === 'categories' ? 'menu-item-active' : 'menu-item-inactive'"
    :aria-current="page === 'categories' ? 'page' : null"
  >
    <!-- icon (outline: no fill, stroke follows current color) -->
    <svg
      :class="page === 'categories' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
      class="stroke-current"
      width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
    >
      <path
        d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"
        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
      />
      <path
        d="M6 6h.008v.008H6V6Z"
        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
      />
    </svg>

    <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Categories</span>
  </a>
</li>

<!-- Menu Item: Forum -->
<li class="mt-2">
  <a
    href="<?php echo e(route('admin.questions.index')); ?>"
    class="menu-item group"
    :class="page === 'forum' ? 'menu-item-active' : 'menu-item-inactive'"
    :aria-current="page === 'forum' ? 'page' : null"
  >
    <!-- Icon for Forum (speech bubble / questions) -->
    <svg
      :class="page === 'forum' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
      class="stroke-current"
      width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
    >
      <path
        d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.07.513C3.119 3.708 2 4.972 2 6.741v7.71z"
        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
      />
    </svg>

    <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Forum</span>
  </a>
</li>

         
          
          
          
        </ul>
      </div>


    </nav>
    <!-- Sidebar Menu -->

    <!-- Promo Box -->
    <!-- <div
      :class="sidebarToggle ? 'lg:hidden' : ''"
      class="mx-auto mb-10 w-full max-w-60 rounded-2xl bg-gray-50 px-4 py-5 text-center"
    >
      <h3 class="mb-2 font-semibold text-gray-900">
        #1 Tailwind CSS Dashboard
      </h3>
      <p class="mb-4 text-gray-500 text-theme-sm">
        Leading Tailwind CSS Admin Template with 400+ UI Component and Pages.
      </p>
      <a
        href="https://tailadmin.com/pricing"
        target="_blank"
        rel="nofollow"
        class="flex items-center justify-center p-3 font-medium text-white rounded-lg bg-brand-500 text-theme-sm hover:bg-brand-600"
      >
        Purchase Plan
      </a>

    </div> -->
    <!-- Promo Box -->
  </div>
</aside><?php /**PATH C:\Users\ashre\Desktop\Synapse_Waste2Product\resources\views/admin/partials/sidebar.blade.php ENDPATH**/ ?>