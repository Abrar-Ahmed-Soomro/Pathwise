import { describe, it, expect } from "vitest";
import { mount } from "@vue/test-utils";
import SkillCard from "../components/SkillCard.vue";

describe("SkillCard", () => {
  const defaultSkill = {
    name: "React",
    classification: "Frontend",
    description: "JavaScript library for building UIs",
    frequency: 2,
    total_jobs: 5,
  };

  it("renders skill name", () => {
    const wrapper = mount(SkillCard, { props: { skill: defaultSkill } });
    expect(wrapper.text()).toContain("React");
  });

  it("renders classification", () => {
    const wrapper = mount(SkillCard, { props: { skill: defaultSkill } });
    expect(wrapper.text()).toContain("Frontend");
  });

  it("renders description", () => {
    const wrapper = mount(SkillCard, { props: { skill: defaultSkill } });
    expect(wrapper.text()).toContain("JavaScript library");
  });

  it("renders frequency when provided", () => {
    const wrapper = mount(SkillCard, { props: { skill: defaultSkill } });
    expect(wrapper.text()).toContain("2/5");
  });

  it("does not render frequency when not provided", () => {
    const skill = { ...defaultSkill, frequency: undefined };
    const wrapper = mount(SkillCard, { props: { skill } });
    expect(wrapper.text()).not.toContain("/");
  });
});
