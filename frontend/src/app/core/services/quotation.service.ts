import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

import { environment } from '../../../environments/environment';
import { QuotationRequest, QuotationResponse } from '../models/quotation.models';

@Injectable({ providedIn: 'root' })
export class QuotationService {
  private readonly http = inject(HttpClient);

  getQuotation(payload: QuotationRequest): Observable<QuotationResponse> {
    return this.http.post<QuotationResponse>(
      `${environment.apiBaseUrl}/quotation`,
      payload,
    );
  }

  getQuotations(payload: QuotationRequest): Observable<QuotationResponse> {
    return this.http.post<QuotationResponse>(
      `${environment.apiBaseUrl}/my-quotations`,
      payload,
    );
  }
}
