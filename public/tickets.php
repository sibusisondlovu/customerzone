<?php
require_once __DIR__ . '/../src/Auth.php';
$auth = new Auth();
$auth->requireLogin();
$user = $auth->getUser();

$currentPage = 'tickets';
$pageTitle = 'Support Tickets';

include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/sidebar.php';
?>

<div class="lg:pl-72">
     <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
         <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
             <div class="flex items-center gap-x-4 lg:gap-x-6 ml-auto">
                 <span class="text-sm font-semibold leading-6 text-gray-900"><?php echo htmlspecialchars($user['first_name']); ?></span>
             </div>
        </div>
    </div>
    <main class="py-10">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-semibold leading-7 text-gray-900">Support Tickets</h1>
                 <button class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Open Ticket</button>
            </div>
             <div class="mt-6 border-t border-gray-100">
                 <p class="mt-4 text-gray-500">No active tickets.</p>
            </div>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
