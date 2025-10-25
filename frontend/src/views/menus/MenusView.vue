<template>
  <div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Menus</h1>
        <p class="text-sm text-gray-600 mt-1">Manage navigation menus</p>
      </div>
    </div>

    <!-- Alert messages -->
    <Alert
      v-if="alertMessage"
      :type="alertType"
      :message="alertMessage"
      :show="!!alertMessage"
      dismissible
      @dismiss="alertMessage = ''"
    />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Menus List Sidebar -->
      <div class="lg:col-span-1">
        <div class="card">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Your Menus</h2>
            <button
              @click="showCreateMenuModal = true"
              class="text-sm text-blue-600 hover:text-blue-700 font-medium"
            >
              + New Menu
            </button>
          </div>

          <!-- Loading State -->
          <div v-if="menusStore.isLoading && !menusStore.hasMenus" class="text-center py-8">
            <svg class="animate-spin h-6 w-6 mx-auto text-blue-600" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="text-gray-600 mt-2 text-sm">Loading...</p>
          </div>

          <!-- Empty State -->
          <div v-else-if="!menusStore.hasMenus" class="text-center py-8">
            <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <p class="text-gray-600 mt-2 text-sm">No menus yet</p>
          </div>

          <!-- Menus List -->
          <div v-else class="space-y-2">
            <button
              v-for="menu in menusStore.menus"
              :key="menu.id"
              @click="selectMenu(menu)"
              :class="[
                'w-full text-left px-4 py-3 rounded-lg border-2 transition-colors',
                selectedMenu?.id === menu.id
                  ? 'border-blue-500 bg-blue-50'
                  : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'
              ]"
            >
              <div class="flex items-center justify-between">
                <div class="flex-1">
                  <h3 class="font-medium text-gray-900">{{ menu.name }}</h3>
                  <p class="text-xs text-gray-500">{{ menu.location || 'No location' }}</p>
                </div>
                <div class="flex gap-1">
                  <button
                    @click.stop="editMenu(menu)"
                    class="p-1 text-gray-400 hover:text-blue-600"
                    title="Edit menu"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </button>
                  <button
                    @click.stop="confirmDeleteMenu(menu)"
                    class="p-1 text-gray-400 hover:text-red-600"
                    title="Delete menu"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
              </div>
            </button>
          </div>
        </div>
      </div>

      <!-- Menu Items Editor -->
      <div class="lg:col-span-2">
        <div v-if="!selectedMenu" class="card text-center py-12">
          <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <h3 class="text-lg font-medium text-gray-900 mt-4">Select a menu</h3>
          <p class="text-gray-600 mt-2">Choose a menu from the list to manage its items</p>
        </div>

        <div v-else class="card">
          <div class="flex items-center justify-between mb-6">
            <div>
              <h2 class="text-lg font-semibold text-gray-900">{{ selectedMenu.name }}</h2>
              <p class="text-sm text-gray-500">{{ selectedMenu.location || 'No location set' }}</p>
            </div>
            <button
              @click="showCreateItemModal = true"
              class="btn-primary inline-flex items-center"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              Add Item
            </button>
          </div>

          <!-- Menu Items List -->
          <div v-if="!menusStore.hasMenuItems" class="text-center py-12 border-2 border-dashed border-gray-300 rounded-lg">
            <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <h3 class="text-sm font-medium text-gray-900 mt-2">No menu items</h3>
            <p class="text-sm text-gray-500 mt-1">Add your first menu item</p>
          </div>

          <div v-else class="space-y-2">
            <div
              v-for="item in sortedMenuItems"
              :key="item.id"
              class="bg-white border border-gray-200 rounded-lg p-4 hover:border-gray-300 transition-colors"
              :style="{ marginLeft: `${(item.parent_id ? 1 : 0) * 24}px` }"
            >
              <div class="flex items-center justify-between">
                <div class="flex items-center flex-1">
                  <div class="cursor-move mr-3 text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                    </svg>
                  </div>
                  <div class="flex-1">
                    <h4 class="font-medium text-gray-900">{{ item.title }}</h4>
                    <p class="text-sm text-gray-500">
                      {{ item.type === 'custom' ? item.url : item.type }}
                      <span v-if="item.target === '_blank'" class="ml-2 text-xs text-gray-400">(New tab)</span>
                    </p>
                  </div>
                </div>
                <div class="flex gap-2">
                  <button
                    @click="editMenuItem(item)"
                    class="px-3 py-1.5 text-sm font-medium text-blue-600 hover:bg-blue-50 rounded"
                  >
                    Edit
                  </button>
                  <button
                    @click="confirmDeleteItem(item)"
                    class="px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50 rounded"
                  >
                    Delete
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Menu Modal -->
    <div
      v-if="showCreateMenuModal || showEditMenuModal"
      class="fixed inset-0 z-50 overflow-y-auto"
      aria-labelledby="modal-title"
      role="dialog"
      aria-modal="true"
    >
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeMenuModal"></div>

        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
          <div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
              {{ showEditMenuModal ? 'Edit Menu' : 'Create New Menu' }}
            </h3>

            <form @submit.prevent="handleMenuSubmit" class="space-y-4">
              <FormInput
                v-model="menuFormData.name"
                label="Menu Name"
                placeholder="Main Menu"
                :error="menuErrors.name"
                required
              />

              <FormInput
                v-model="menuFormData.location"
                label="Location"
                placeholder="header, footer, sidebar"
                :error="menuErrors.location"
                help="Where this menu will be displayed"
              />

              <FormTextarea
                v-model="menuFormData.description"
                label="Description"
                placeholder="Menu description..."
                :rows="3"
                :error="menuErrors.description"
              />

              <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                <button
                  type="submit"
                  :disabled="isLoadingMenu"
                  class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:col-start-2 sm:text-sm disabled:opacity-50"
                >
                  {{ isLoadingMenu ? 'Saving...' : (showEditMenuModal ? 'Update' : 'Create') }}
                </button>
                <button
                  type="button"
                  @click="closeMenuModal"
                  :disabled="isLoadingMenu"
                  class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:col-start-1 sm:text-sm"
                >
                  Cancel
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Menu Item Modal -->
    <div
      v-if="showCreateItemModal || showEditItemModal"
      class="fixed inset-0 z-50 overflow-y-auto"
      aria-labelledby="modal-title"
      role="dialog"
      aria-modal="true"
    >
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeItemModal"></div>

        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
          <div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
              {{ showEditItemModal ? 'Edit Menu Item' : 'Add Menu Item' }}
            </h3>

            <form @submit.prevent="handleItemSubmit" class="space-y-4">
              <FormInput
                v-model="itemFormData.title"
                label="Title"
                placeholder="Menu item title"
                :error="itemErrors.title"
                required
              />

              <FormSelect
                v-model="itemFormData.type"
                label="Type"
                :options="itemTypeOptions"
                value-key="value"
                label-key="label"
                :error="itemErrors.type"
                required
              />

              <FormInput
                v-if="itemFormData.type === 'custom'"
                v-model="itemFormData.url"
                label="URL"
                placeholder="https://example.com or /about"
                :error="itemErrors.url"
                required
              />

              <FormSelect
                v-model="itemFormData.parent_id"
                label="Parent Item"
                :options="parentItemOptions"
                value-key="id"
                label-key="title"
                placeholder="None (Top Level)"
                :error="itemErrors.parent_id"
              />

              <FormSelect
                v-model="itemFormData.target"
                label="Open In"
                :options="targetOptions"
                value-key="value"
                label-key="label"
                :error="itemErrors.target"
              />

              <FormInput
                v-model="itemFormData.css_class"
                label="CSS Class"
                placeholder="custom-class"
                :error="itemErrors.css_class"
                help="Optional CSS classes"
              />

              <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                <button
                  type="submit"
                  :disabled="isLoadingItem"
                  class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:col-start-2 sm:text-sm disabled:opacity-50"
                >
                  {{ isLoadingItem ? 'Saving...' : (showEditItemModal ? 'Update' : 'Add') }}
                </button>
                <button
                  type="button"
                  @click="closeItemModal"
                  :disabled="isLoadingItem"
                  class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:col-start-1 sm:text-sm"
                >
                  Cancel
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Menu Confirmation Modal -->
    <div
      v-if="showDeleteMenuModal"
      class="fixed inset-0 z-50 overflow-y-auto"
      aria-labelledby="modal-title"
      role="dialog"
      aria-modal="true"
    >
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showDeleteMenuModal = false"></div>

        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
          <div class="sm:flex sm:items-start">
            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
              <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
              <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                Delete Menu
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Are you sure you want to delete "{{ menuToDelete?.name }}"? All menu items will also be deleted. This action cannot be undone.
                </p>
              </div>
            </div>
          </div>
          <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
            <button
              @click="handleDeleteMenu"
              :disabled="isDeleting"
              type="button"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
            >
              {{ isDeleting ? 'Deleting...' : 'Delete' }}
            </button>
            <button
              @click="showDeleteMenuModal = false"
              :disabled="isDeleting"
              type="button"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Item Confirmation Modal -->
    <div
      v-if="showDeleteItemModal"
      class="fixed inset-0 z-50 overflow-y-auto"
      aria-labelledby="modal-title"
      role="dialog"
      aria-modal="true"
    >
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showDeleteItemModal = false"></div>

        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
          <div class="sm:flex sm:items-start">
            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
              <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
              <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                Delete Menu Item
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Are you sure you want to delete "{{ itemToDelete?.title }}"? This action cannot be undone.
                </p>
              </div>
            </div>
          </div>
          <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
            <button
              @click="handleDeleteItem"
              :disabled="isDeleting"
              type="button"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
            >
              {{ isDeleting ? 'Deleting...' : 'Delete' }}
            </button>
            <button
              @click="showDeleteItemModal = false"
              :disabled="isDeleting"
              type="button"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useMenusStore } from '@/stores/menus'
import FormInput from '@/components/forms/FormInput.vue'
import FormTextarea from '@/components/forms/FormTextarea.vue'
import FormSelect from '@/components/forms/FormSelect.vue'
import Alert from '@/components/common/Alert.vue'

const menusStore = useMenusStore()

const selectedMenu = ref(null)
const showCreateMenuModal = ref(false)
const showEditMenuModal = ref(false)
const showCreateItemModal = ref(false)
const showEditItemModal = ref(false)
const showDeleteMenuModal = ref(false)
const showDeleteItemModal = ref(false)
const menuToDelete = ref(null)
const itemToDelete = ref(null)
const editingMenu = ref(null)
const editingItem = ref(null)
const isLoadingMenu = ref(false)
const isLoadingItem = ref(false)
const isDeleting = ref(false)
const alertMessage = ref('')
const alertType = ref('success')

const menuFormData = reactive({
  name: '',
  location: '',
  description: '',
})

const itemFormData = reactive({
  title: '',
  type: 'custom',
  url: '',
  parent_id: '',
  target: '_self',
  css_class: '',
})

const menuErrors = reactive({})
const itemErrors = reactive({})

const itemTypeOptions = [
  { value: 'custom', label: 'Custom Link' },
  { value: 'page', label: 'Page' },
  { value: 'post', label: 'Post' },
  { value: 'category', label: 'Category' },
]

const targetOptions = [
  { value: '_self', label: 'Same Tab' },
  { value: '_blank', label: 'New Tab' },
]

const sortedMenuItems = computed(() => {
  return [...menusStore.menuItems].sort((a, b) => a.order - b.order)
})

const parentItemOptions = computed(() => {
  // Filter out current item when editing to prevent circular reference
  if (editingItem.value) {
    return menusStore.menuItems.filter(item =>
      item.id !== editingItem.value.id && !item.parent_id
    )
  }
  return menusStore.menuItems.filter(item => !item.parent_id)
})

async function selectMenu(menu) {
  selectedMenu.value = menu
  await menusStore.fetchMenuItems(menu.id)
}

function editMenu(menu) {
  editingMenu.value = menu
  menuFormData.name = menu.name
  menuFormData.location = menu.location || ''
  menuFormData.description = menu.description || ''
  showEditMenuModal.value = true
}

function closeMenuModal() {
  showCreateMenuModal.value = false
  showEditMenuModal.value = false
  editingMenu.value = null
  resetMenuForm()
}

function resetMenuForm() {
  menuFormData.name = ''
  menuFormData.location = ''
  menuFormData.description = ''
  Object.keys(menuErrors).forEach(key => delete menuErrors[key])
}

async function handleMenuSubmit() {
  Object.keys(menuErrors).forEach(key => delete menuErrors[key])

  isLoadingMenu.value = true
  try {
    const data = {
      name: menuFormData.name,
      location: menuFormData.location || null,
      description: menuFormData.description || null,
    }

    if (showEditMenuModal.value) {
      await menusStore.updateMenu(editingMenu.value.id, data)
      alertType.value = 'success'
      alertMessage.value = 'Menu updated successfully'

      if (selectedMenu.value?.id === editingMenu.value.id) {
        selectedMenu.value = { ...selectedMenu.value, ...data }
      }
    } else {
      const newMenu = await menusStore.createMenu(data)
      alertType.value = 'success'
      alertMessage.value = 'Menu created successfully'
      selectedMenu.value = newMenu
    }

    closeMenuModal()
    await menusStore.fetchMenus()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to save menu'

    if (error.response?.data?.errors) {
      Object.assign(menuErrors, error.response.data.errors)
    }
  } finally {
    isLoadingMenu.value = false
  }
}

function confirmDeleteMenu(menu) {
  menuToDelete.value = menu
  showDeleteMenuModal.value = true
}

async function handleDeleteMenu() {
  if (!menuToDelete.value) return

  isDeleting.value = true
  try {
    await menusStore.deleteMenu(menuToDelete.value.id)
    alertType.value = 'success'
    alertMessage.value = 'Menu deleted successfully'
    showDeleteMenuModal.value = false
    menuToDelete.value = null

    if (selectedMenu.value?.id === menuToDelete.value.id) {
      selectedMenu.value = null
    }

    await menusStore.fetchMenus()
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to delete menu'
  } finally {
    isDeleting.value = false
  }
}

function editMenuItem(item) {
  editingItem.value = item
  itemFormData.title = item.title
  itemFormData.type = item.type
  itemFormData.url = item.url || ''
  itemFormData.parent_id = item.parent_id || ''
  itemFormData.target = item.target || '_self'
  itemFormData.css_class = item.css_class || ''
  showEditItemModal.value = true
}

function closeItemModal() {
  showCreateItemModal.value = false
  showEditItemModal.value = false
  editingItem.value = null
  resetItemForm()
}

function resetItemForm() {
  itemFormData.title = ''
  itemFormData.type = 'custom'
  itemFormData.url = ''
  itemFormData.parent_id = ''
  itemFormData.target = '_self'
  itemFormData.css_class = ''
  Object.keys(itemErrors).forEach(key => delete itemErrors[key])
}

async function handleItemSubmit() {
  Object.keys(itemErrors).forEach(key => delete itemErrors[key])

  if (!selectedMenu.value) return

  isLoadingItem.value = true
  try {
    const data = {
      title: itemFormData.title,
      type: itemFormData.type,
      url: itemFormData.url || null,
      parent_id: itemFormData.parent_id || null,
      target: itemFormData.target,
      css_class: itemFormData.css_class || null,
    }

    if (showEditItemModal.value) {
      await menusStore.updateMenuItem(selectedMenu.value.id, editingItem.value.id, data)
      alertType.value = 'success'
      alertMessage.value = 'Menu item updated successfully'
    } else {
      await menusStore.createMenuItem(selectedMenu.value.id, data)
      alertType.value = 'success'
      alertMessage.value = 'Menu item added successfully'
    }

    closeItemModal()
    await menusStore.fetchMenuItems(selectedMenu.value.id)
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to save menu item'

    if (error.response?.data?.errors) {
      Object.assign(itemErrors, error.response.data.errors)
    }
  } finally {
    isLoadingItem.value = false
  }
}

function confirmDeleteItem(item) {
  itemToDelete.value = item
  showDeleteItemModal.value = true
}

async function handleDeleteItem() {
  if (!itemToDelete.value || !selectedMenu.value) return

  isDeleting.value = true
  try {
    await menusStore.deleteMenuItem(selectedMenu.value.id, itemToDelete.value.id)
    alertType.value = 'success'
    alertMessage.value = 'Menu item deleted successfully'
    showDeleteItemModal.value = false
    itemToDelete.value = null

    await menusStore.fetchMenuItems(selectedMenu.value.id)
  } catch (error) {
    alertType.value = 'error'
    alertMessage.value = error.response?.data?.message || 'Failed to delete menu item'
  } finally {
    isDeleting.value = false
  }
}

onMounted(async () => {
  await menusStore.fetchMenus()
  if (menusStore.hasMenus) {
    await selectMenu(menusStore.menus[0])
  }
})
</script>
