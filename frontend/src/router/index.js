import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "../stores/auth";
import AuthLayout from "../layouts/AuthLayout.vue";
import MainLayout from "../layouts/MainLayout.vue";

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: "/",
      component: MainLayout,
      meta: { auth: true },
      children: [
        {
          path: "",
          name: "home",
          component: () => import("../views/DashboardView.vue"),
        },
        {
          path: "create",
          name: "create",
          component: () => import("../views/HomeView.vue"),
        },
        {
          path: "pathwise",
          name: "pathwise",
          component: () => import("../views/PathwiseView.vue"),
        },
        {
          path: "profile",
          name: "profile",
          component: () => import("../views/ProfileView.vue"),
        },
      ],
    },
    {
      path: "/",
      component: AuthLayout,
      meta: { guest: true },
      children: [
        {
          path: "login",
          name: "login",
          component: () => import("../views/LoginView.vue"),
        },
        {
          path: "register",
          name: "register",
          component: () => import("../views/RegisterView.vue"),
        },
      ],
    },
  ],
});

router.beforeEach((to, from, next) => {
  const auth = useAuthStore();

  const needsAuth = to.matched.some((r) => r.meta.auth);
  const needsGuest = to.matched.some((r) => r.meta.guest);

  if (needsAuth && !auth.isAuthenticated) {
    next({ name: "login" });
  } else if (needsGuest && auth.isAuthenticated) {
    next({ name: "home" });
  } else {
    next();
  }
});

export default router;
