<template>
  <div v-if="open" class="modalOverlay" @click.self="emit('close')">
    <div class="modalCard">
      <div class="modalHeader">
        <div class="modalTitle">Project Form</div>
        <button class="iconBtn" @click="emit('close')" aria-label="Close">✕</button>
      </div>

      <div class="modalBody">
        <div class="row">
          <div class="lbl">Project Name:</div>
          <div class="ctl">
            <input class="input inputMed" v-model.trim="form.projectname" type="text" />
          </div>
        </div>

        <div class="row">
          <div class="lbl">Drive URL:</div>
          <div class="ctl">
            <input class="input" v-model.trim="form.drive_url" type="text" />
          </div>
        </div>

        <div class="row">
          <div class="lbl">Default Open:</div>
          <div class="ctl">
            <label style="display:flex; align-items:center; gap:10px;">
              <input type="checkbox" v-model="defaultOpenBool" />
              <span>Yes</span>
            </label>
          </div>
        </div>

        <div v-if="error" class="err" style="margin-top:12px;">
          {{ error }}
        </div>
      </div>

      <div class="modalFooter">
        <div class="actions">
          <button v-if="!isNew" class="btnDanger" :disabled="saving" @click="onDelete">Delete</button>
        </div>

        <div class="actions">
          <button class="btnPrimary" :disabled="saving || !canSave" @click="onSave">
            {{ saving ? 'Saving…' : 'Save and return' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue'
import { createProject, updateProject, deleteProject } from '../api/projects.js'

const props = defineProps({
  open: { type: Boolean, default: false },
  row: { type: Object, default: null },
})

const emit = defineEmits(['close', 'saved'])

const saving = ref(false)
const error = ref('')

const form = reactive({
  idprojects: null,
  projectname: '',
  drive_url: '',
  defaultopen: 1,
})

const isNew = computed(() => !form.idprojects)
const canSave = computed(() => String(form.projectname || '').trim().length > 0)

const defaultOpenBool = computed({
  get: () => Number(form.defaultopen) === 1,
  set: (v) => { form.defaultopen = v ? 1 : 0 },
})

watch(
    () => props.open,
    (v) => {
      if (!v) return
      error.value = ''
      const r = props.row

      if (!r) {
        Object.assign(form, {
          idprojects: null,
          projectname: '',
          drive_url: '',
          defaultopen: 1,
        })
        return
      }

      Object.assign(form, {
        idprojects: r.idprojects ?? null,
        projectname: r.projectname ?? '',
        drive_url: r.drive_url ?? '',
        defaultopen: Number(r.defaultopen ?? 0) ? 1 : 0,
      })
    },
    { immediate: true }
)

function payload() {
  return {
    projectname: String(form.projectname || '').trim(),
    drive_url: String(form.drive_url || '').trim() || null,
    defaultopen: Number(form.defaultopen) ? 1 : 0,
  }
}

async function onSave() {
  saving.value = true
  error.value = ''
  try {
    if (isNew.value) await createProject(payload())
    else await updateProject(form.idprojects, payload())
    emit('saved')
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}

async function onDelete() {
  if (!form.idprojects) return

  saving.value = true
  error.value = ''
  try {
    await deleteProject(form.idprojects)
    emit('saved')
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}

</script>

<style scoped>
/* same spacing pattern as your PadLocation modal */

.formColWrap {
  display: flex;
  flex-direction: column;
  gap: 14px; /* slightly more vertical gap */
}

/* two-column label/input grid */
.row {
  display: grid;
  grid-template-columns: 180px 1fr;
  align-items: center;
  gap: 14px; /* more horizontal gap */
  min-height: 42px; /* gives breathing room like old version */
}

.lbl {
  text-align: right;
  font-weight: 900;
  font-size: 13px;
  color: #111827;
  white-space: nowrap;
}

.ctl {
  width: 100%;
}

/* match old input sizing */
.inputMed {
  max-width: 360px;
}

/* give body padding like previous modal */
.modalBody {
  padding: 20px 24px;
}

/* footer spacing like old versions */
.modalFooter {
  padding: 16px 24px;
}
</style>

