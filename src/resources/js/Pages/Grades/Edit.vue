<script setup>
import { reactive, toRefs } from 'vue';
import { router } from '@inertiajs/vue3';
const props = defineProps({
  grade: Object,
  students: Array,
  subjects: Array,
  classes: Array,
});

const form = reactive({
  student_id: props.grade.student_id,
  subject_id: props.grade.subject_id,
  class_id: props.grade.class_id,
  value: props.grade.value,
  comment: props.grade.comment || ''
});

const errors = reactive({});

const submitForm = () => {
  router.patch(`/grades/${props.grade.id}`, form, {
    onError: (e) => Object.assign(errors, e)
  });
};
</script>
