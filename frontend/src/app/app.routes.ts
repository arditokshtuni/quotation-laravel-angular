import { Routes } from '@angular/router';

import { authGuard, guestGuard } from './core/guards/auth.guard';

export const routes: Routes = [
  {
    path: '',
    pathMatch: 'full',
    redirectTo: 'quotation',
  },
  {
    path: 'login',
    canActivate: [guestGuard],
    loadComponent: () =>
      import('./features/login/login').then((m) => m.LoginComponent),
  },
  {
    path: 'quotation',
    canActivate: [authGuard],
    loadComponent: () =>
      import('./features/quotation/quotation').then((m) => m.QuotationComponent),
  },
  { path: '**', redirectTo: 'quotation' },
];
