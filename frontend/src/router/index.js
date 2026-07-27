import { createRouter, createWebHistory } from "vue-router";
import HomeView from "../views/HomeView.vue";

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: "/",
      name: "home",
      component: HomeView,
    },
    {
      path: "/pathwise",
      name: "pathwise",
      component: () => import("../views/PathwiseView.vue"),
    },
  ],
});

export default router;
