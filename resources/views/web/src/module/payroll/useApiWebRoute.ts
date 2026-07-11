const modules = import.meta.glob('./*/route/*.routes.ts', { eager: true });

const routes = Object.values(modules).flatMap((mod: any) =>
  Array.isArray(mod.default) ? mod.default : [mod.default]
);

export default routes;
