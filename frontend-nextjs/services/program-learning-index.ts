/**
 * Re-export all Program Learning API hooks and types.
 * Pastikan base-query (apiSlice) sudah mendaftarkan tag types:
 * ProgramLearningCategory, ProgramLearning, ProgramLearningQuiz,
 * ProgramLearningSale, ProgramLearningQuizSale
 */

export {
  useGetProgramLearningCategoriesQuery,
  useGetProgramLearningCategoryByIdQuery,
  useCreateProgramLearningCategoryMutation,
  useUpdateProgramLearningCategoryMutation,
  useDeleteProgramLearningCategoryMutation,
} from "./program-learning-category-api";

export {
  useGetProgramLearningsQuery,
  useGetProgramLearningByIdQuery,
  useCreateProgramLearningMutation,
  useUpdateProgramLearningMutation,
  useDeleteProgramLearningMutation,
} from "./program-learning-api";

export {
  useGetProgramLearningQuizzesQuery,
  useGetProgramLearningQuizByIdQuery,
  useCreateProgramLearningQuizMutation,
  useUpdateProgramLearningQuizMutation,
  useDeleteProgramLearningQuizMutation,
} from "./program-learning-quiz-api";

export {
  useGetProgramLearningSalesQuery,
  useGetProgramLearningSaleByIdQuery,
  useCreateProgramLearningSaleMutation,
  useUpdateProgramLearningSaleMutation,
  useDeleteProgramLearningSaleMutation,
} from "./program-learning-sale-api";

export {
  useGetProgramLearningQuizSalesQuery,
  useGetProgramLearningQuizSaleByIdQuery,
  useSubmitProgramLearningQuizMutation,
  useUpdateProgramLearningQuizSaleMutation,
  useDeleteProgramLearningQuizSaleMutation,
} from "./program-learning-quiz-sale-api";
