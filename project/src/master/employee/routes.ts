export const routes = [
  {
    path: '/employee',
    name: 'EmployeeParent',
    component: () => import('pages/ParentPage.vue'),
    meta: {
      isSubmenu: true,
      subtitle: 'Employee',
      parent: 'Admin Area',         // FIX
      roles: ['administrator'],
    },
    redirect: { name: 'Employee' },
    children: [
      {
        path: '',
        name: 'Employee',
        component: () => import('pages/master/employee/ListPage.vue'),
      },
      {
        path: 'manage',
        name: 'ManageEmployee',
        component: () => import('pages/master/employee/FormPage.vue'),
      },
      {
        path: 'detail/:id',
        name: 'DetailEmployee',
        component: () => import('pages/master/employee/DetailPage.vue'),
      },
    ],
  },
];
