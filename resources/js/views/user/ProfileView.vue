<template>
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
            <p class="text-gray-600 mt-1">Update your name or change your password</p>
        </div>

        <div class="space-y-6">
            <AppCard>
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h2>
                <form @submit.prevent="handleUpdateProfile" class="space-y-4">
                    <div v-if="profileSuccess" class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm text-green-600">{{ profileSuccess }}</p>
                    </div>
                    <div v-if="profileError" class="p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm text-red-600">{{ profileError }}</p>
                    </div>

                    <AppInput
                        id="name"
                        v-model="profileForm.name"
                        type="text"
                        label="Name"
                        placeholder="Your name"
                        required
                        :error="profileErrors.name"
                    />

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p class="px-3 py-2 text-sm text-gray-600 bg-gray-50 border border-gray-200 rounded-lg">
                            {{ authStore.user?.email }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">Email address cannot be changed.</p>
                    </div>

                    <AppButton type="submit" :loading="loading">
                        Save Changes
                    </AppButton>
                </form>
            </AppCard>

            <AppCard>
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Change Password</h2>
                <form @submit.prevent="handleChangePassword" class="space-y-4">
                    <div v-if="passwordSuccess" class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm text-green-600">{{ passwordSuccess }}</p>
                    </div>
                    <div v-if="passwordError" class="p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm text-red-600">{{ passwordError }}</p>
                    </div>

                    <AppInput
                        id="current_password"
                        v-model="passwordForm.current_password"
                        type="password"
                        label="Current Password"
                        placeholder="Enter current password"
                        required
                        :error="passwordErrors.current_password"
                    />

                    <AppInput
                        id="password"
                        v-model="passwordForm.password"
                        type="password"
                        label="New Password"
                        placeholder="At least 8 characters"
                        required
                        :error="passwordErrors.password"
                    />

                    <AppInput
                        id="password_confirmation"
                        v-model="passwordForm.password_confirmation"
                        type="password"
                        label="Confirm New Password"
                        placeholder="Repeat new password"
                        required
                        :error="passwordErrors.password_confirmation"
                    />

                    <AppButton type="submit" :loading="passwordLoading">
                        Change Password
                    </AppButton>
                </form>
            </AppCard>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { useAuthStore } from '../../stores/auth';
import { profileService } from '../../services/profileService';
import AppCard from '../../components/AppCard.vue';
import AppInput from '../../components/AppInput.vue';
import AppButton from '../../components/AppButton.vue';

const authStore = useAuthStore();

const loading = ref(false);
const passwordLoading = ref(false);

const profileForm = reactive({ name: '' });
const profileErrors = reactive({ name: '' });
const profileSuccess = ref('');
const profileError = ref('');

const passwordForm = reactive({
    current_password: '',
    password: '',
    password_confirmation: '',
});
const passwordErrors = reactive({
    current_password: '',
    password: '',
    password_confirmation: '',
});
const passwordSuccess = ref('');
const passwordError = ref('');

onMounted(() => {
    profileForm.name = authStore.user?.name || '';
});

const handleUpdateProfile = async () => {
    profileSuccess.value = '';
    profileError.value = '';
    profileErrors.name = '';

    loading.value = true;
    try {
        const response = await profileService.updateProfile({ name: profileForm.name });
        authStore.user = response.user;
        localStorage.setItem('user', JSON.stringify(response.user));
        profileSuccess.value = response.message;
    } catch (e) {
        if (e.response?.data?.errors) {
            const apiErrors = e.response.data.errors;
            profileErrors.name = apiErrors.name?.[0] || '';
        } else {
            profileError.value = e.response?.data?.message || 'Failed to update profile';
        }
    } finally {
        loading.value = false;
    }
};

const handleChangePassword = async () => {
    passwordSuccess.value = '';
    passwordError.value = '';
    Object.keys(passwordErrors).forEach(key => (passwordErrors[key] = ''));

    passwordLoading.value = true;
    try {
        const response = await profileService.updateProfile({
            current_password: passwordForm.current_password,
            password: passwordForm.password,
            password_confirmation: passwordForm.password_confirmation,
        });
        passwordSuccess.value = response.message;
        passwordForm.current_password = '';
        passwordForm.password = '';
        passwordForm.password_confirmation = '';
    } catch (e) {
        if (e.response?.data?.errors) {
            const apiErrors = e.response.data.errors;
            Object.keys(passwordErrors).forEach(key => {
                passwordErrors[key] = apiErrors[key]?.[0] || '';
            });
        } else {
            passwordError.value = e.response?.data?.message || 'Failed to change password';
        }
    } finally {
        passwordLoading.value = false;
    }
};
</script>
