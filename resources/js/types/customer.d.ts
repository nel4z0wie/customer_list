import { Category } from "./category";


export type Customer = {
  id: number;
  name: string;
  email: string;
  phone: string;
  address: string;
  category_id?: Category['id'];
  category?: Category;
  created_at: string;
  updated_at: string;
};
