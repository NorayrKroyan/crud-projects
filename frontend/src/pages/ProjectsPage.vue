<template>
  <div class="container">
    <div class="pageHeader">
      <p class="pageTitle">Projects</p>
      <button class="btnPrimary" @click="openNew">
        New Project
      </button>
    </div>

    <div v-if="err" class="err">{{ err }}</div>

    <div class="card">
      <!-- Controls (same as old design) -->
      <div class="dtControls">
        <div class="dtLeft">
          <span>Show</span>
          <select class="dtSelect" v-model.number="pageSize" @change="page = 1">
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
          <span>entries</span>
        </div>

        <div class="dtRight">
          <label class="dtSearchLabel">Search:</label>
          <input class="dtSearchInput" v-model.trim="q" />
        </div>
      </div>

      <!-- Drag instruction note -->
      <div v-if="!dragDisabled" class="dtInfo dragNote">
        Note: Drag and drop items to change the sort order.
      </div>

      <table class="table striped compact">
        <thead>
        <tr>
          <th style="width:42px;"></th>
          <th>Project Name</th>
        </tr>
        </thead>

        <!-- Empty -->
        <tbody v-if="rows.length === 0">
        <tr>
          <td colspan="2" class="empty">No projects found.</td>
        </tr>
        </tbody>

        <!-- Draggable -->
        <draggable
            v-else
            :list="rows"
            item-key="idprojects"
            tag="tbody"
            handle=".dragHandle"
            :disabled="dragDisabled"
            @end="onReorder"
        >
          <template #item="{ element }">
            <tr>
              <td
                  class="dragHandle"
                  :title="dragDisabled ? 'Reorder disabled while searching / paging' : 'Drag to reorder'"
              >
                ☰
              </td>

              <td>
                <a href="#" class="link" @click.prevent="openEdit(element)">
                  {{ element.projectname || '—' }}
                </a>
              </td>
            </tr>
          </template>
        </draggable>
      </table>

      <!-- Footer (same as old layout) -->
      <div class="dtFooter">
        <div class="dtInfo">
          Showing {{ startRow }} to {{ endRow }} of {{ filtered.length }}
        </div>

        <div class="dtPager">
          <button class="dtPagerBtn" :disabled="page <= 1" @click="page--">
            Previous
          </button>

          <button class="dtPagerBtn" :disabled="page >= totalPages" @click="page++">
            Next
          </button>
        </div>
      </div>
    </div>

    <ProjectModal
        :open="modalOpen"
        :row="selected"
        @close="modalOpen = false"
        @saved="onChanged"
    />
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import draggable from 'vuedraggable'
import ProjectModal from '../components/ProjectModal.vue'
import { listProjects, reorderProjects } from '../api/projects.js'

const allRows = ref([])
const rows = ref([])

const err = ref('')
const q = ref('')

const page = ref(1)
const pageSize = ref(25)

const modalOpen = ref(false)
const selected = ref(null)

onMounted(reload)

watch(q, () => { page.value = 1; applyPaging() })
watch(page, () => applyPaging())
watch(pageSize, () => { page.value = 1; applyPaging() })

async function reload() {
  err.value = ''
  try {
    const data = await listProjects()
    allRows.value = Array.isArray(data) ? data : (data?.data ?? [])
    applyPaging()
  } catch (e) {
    err.value = e?.message || String(e)
  }
}

function openEdit(r) {
  selected.value = r
  modalOpen.value = true
}

function openNew() {
  selected.value = null
  modalOpen.value = true
}

const filtered = computed(() => {
  if (!q.value) return allRows.value
  const s = q.value.toLowerCase()
  return allRows.value.filter(r =>
      JSON.stringify(r).toLowerCase().includes(s)
  )
})

const totalPages = computed(() =>
    Math.max(1, Math.ceil(filtered.value.length / pageSize.value))
)

const startRow = computed(() =>
    filtered.value.length ? (page.value - 1) * pageSize.value + 1 : 0
)

const endRow = computed(() =>
    Math.min(page.value * pageSize.value, filtered.value.length)
)

const dragDisabled = computed(() => !!q.value || page.value !== 1)

function applyPaging() {
  if (page.value > totalPages.value) page.value = totalPages.value

  const start = (page.value - 1) * pageSize.value
  rows.value = filtered.value.slice(start, start + pageSize.value)
}

async function onReorder() {
  if (dragDisabled.value) return

  const firstIds = new Set(rows.value.map(r => r.idprojects))
  const rest = allRows.value.filter(r => !firstIds.has(r.idprojects))
  const newAll = [...rows.value, ...rest]

  const payload = newAll.map((r, i) => ({
    id: r.idprojects,
    orderby: i + 1,
  }))

  err.value = ''
  try {
    await reorderProjects(payload)
    await reload()
  } catch (e) {
    err.value = e?.message || String(e)
  }
}

async function onChanged() {
  modalOpen.value = false
  await reload()
}
</script>

<style scoped>
.mono {
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
}

.dragHandle {
  cursor: grab;
  user-select: none;
  text-align: center;
  opacity: 0.75;
}
.dragHandle:active { cursor: grabbing; }

/* subtle note styling, consistent with dtInfo */
.dragNote {
  padding: 6px 0 10px 0;
  font-size: 13px;
  opacity: 0.85;
}
</style>
