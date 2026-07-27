import { describe, it, expect, beforeEach } from "vitest";
import { setActivePinia, createPinia } from "pinia";
import { usePathwiseStore } from "../stores/pathwise";

describe("Pathwise Store", () => {
  beforeEach(() => {
    setActivePinia(createPinia());
  });

  it("initializes with default state", () => {
    const store = usePathwiseStore();
    expect(store.currentPlan).toBeNull();
    expect(store.pastPlans).toEqual([]);
    expect(store.jobs).toEqual([]);
    expect(store.loading).toBe(false);
    expect(store.error).toBeNull();
  });

  it("clears error", () => {
    const store = usePathwiseStore();
    store.error = "Some error";
    store.clearError();
    expect(store.error).toBeNull();
  });
});
