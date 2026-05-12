export interface QuotationRequest {
  age: string;
  currency_id: string;
  start_date: string;
  end_date: string;
}

export interface QuotationResponse {
  quotation_id?: number;
  total?: number;
  currency?: string;
  [key: string]: unknown;
}
