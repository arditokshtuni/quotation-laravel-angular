import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable, map } from 'rxjs';

import { environment } from '../../../environments/environment';
import { Currency } from '../models/currency.models';

@Injectable({ providedIn: 'root' })
export class CurrencyService {
  private readonly http = inject(HttpClient);

  getCurrencies(): Observable<Currency[]> {
    return this.http
      .get<Currency[] | { data: Currency[] }>(`${environment.apiBaseUrl}/currencies`)
      .pipe(map((res) => (Array.isArray(res) ? res : (res?.data ?? []))));
  }
}
