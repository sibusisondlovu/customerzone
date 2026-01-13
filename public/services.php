<?php
require_once __DIR__ . '/../src/Auth.php';
$auth = new Auth();
$auth->requireLogin();
$user = $auth->getUser();

$db = new Database();
$services = $db->fetchAll("SELECT * FROM services WHERE user_id = ? ORDER BY start_date DESC", [$user['id']]);

$currentPage = 'services';
$pageTitle = 'My Services';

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
            <h1 class="text-2xl font-semibold leading-7 text-gray-900">My Services</h1>
            
            <div class="mt-8 flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <?php if (empty($services)): ?>
                            <div class="text-center py-10 bg-white rounded-lg border border-gray-200">
                                <p class="text-gray-500">No active services found.</p>
                                <button class="mt-4 rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Order New Service</button>
                            </div>
                        <?php else: ?>
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead>
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Product/Service</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Pricing</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Next Due Date</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                            <span class="sr-only">Manage</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    <?php foreach ($services as $service): ?>
                                    <tr>
                                        <td class="whitespace-nowrap py-5 pl-4 pr-3 text-sm sm:pl-0">
                                            <div class="font-medium text-gray-900"><?php echo htmlspecialchars($service['name']); ?></div>
                                            <div class="text-gray-500"><?php echo htmlspecialchars($service['billing_cycle']); ?></div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-5 text-sm text-gray-500">
                                            <span class="font-medium text-gray-900">R<?php echo number_format($service['price'], 2); ?></span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-5 text-sm text-gray-500">
                                            <?php echo htmlspecialchars($service['next_due_date']); ?>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-5 text-sm">
                                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset <?php echo ($service['status'] == 'Active') ? 'bg-green-50 text-green-700 ring-green-600/20' : 'bg-red-50 text-red-700 ring-red-600/20'; ?>">
                                                <?php echo htmlspecialchars($service['status']); ?>
                                            </span>
                                        </td>
                                        <td class="relative whitespace-nowrap py-5 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900">Manage<span class="sr-only">, <?php echo htmlspecialchars($service['name']); ?></span></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
        </div>
    </main>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
